<?php
namespace App\Controllers;
use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class CartController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        
        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        $userId = session()->get('id');
        $cart = $cartModel->where('user_id', $userId)->first();
        
        $data['items'] = [];
        $data['total'] = 0;
        
        if ($cart) {
            $data['items'] = $cartItemModel->select('cart_items.*, products.name as product_name, products.price')
                ->join('products', 'products.id = cart_items.product_id')
                ->where('cart_id', $cart['id'])->findAll();
                
            foreach ($data['items'] as $item) {
                $data['total'] += $item['subtotal'];
            }
        }
        return view('frontend/cart', $data);
    }

    public function add($productId)
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        
        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        $productModel = new ProductModel();
        $userId = session()->get('id');
        
        $cart = $cartModel->where('user_id', $userId)->first();
        if (!$cart) {
            $cartModel->save(['user_id' => $userId]);
            $cartId = $cartModel->insertID();
        } else {
            $cartId = $cart['id'];
        }

        $product = $productModel->find($productId);
        $cartItemModel->save([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'quantity' => 1,
            'subtotal' => $product['price'] * 1
        ]);

        return redirect()->to('/cart');
    }

    public function checkout()
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        
        $userId = session()->get('id');
        $cart = $cartModel->where('user_id', $userId)->first();
        
        $data['items'] = [];
        $data['total'] = 0;
        
        if ($cart) {
            $data['items'] = $cartItemModel->select('cart_items.*, products.name as product_name, products.price')
                ->join('products', 'products.id = cart_items.product_id')
                ->where('cart_id', $cart['id'])->findAll();
            foreach ($data['items'] as $item) {
                $data['total'] += $item['subtotal'];
            }
        }

        return view('frontend/checkout', $data);
    }

    public function processCheckout()
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        
        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        $orderModel = new OrderModel();
        $orderDetailModel = new OrderDetailModel();

        $userId = session()->get('id');
        $cart = $cartModel->where('user_id', $userId)->first();

        // Get shipping address data from POST
        $shippingAddress = $this->request->getPost('shipping_address');
        $latitude        = $this->request->getPost('latitude');
        $longitude       = $this->request->getPost('longitude');

        // Validate location is selected
        if (empty($latitude) || empty($longitude)) {
            return redirect()->back()->withInput()->with('error', 'Silakan pilih lokasi pengiriman di peta terlebih dahulu.');
        }

        if (empty($shippingAddress)) {
            return redirect()->back()->withInput()->with('error', 'Alamat pengiriman wajib diisi.');
        }
        
        if ($cart) {
            $items = $cartItemModel->select('cart_items.*, products.name as product_name, products.price')
                ->join('products', 'products.id = cart_items.product_id')
                ->where('cart_id', $cart['id'])->findAll();
            $total = 0;
            foreach ($items as $item) {
                $total += $item['subtotal'];
            }
            
            $orderCode = 'ORD-' . strtoupper(uniqid());
            $totalPrice = $total + 20000; // include shipping mock

            $orderData = [
                'user_id'          => $userId,
                'order_code'       => $orderCode,
                'total_price'      => $totalPrice,
                'status'           => 'pending',
                'payment_status'   => 'pending',
                'shipping_address' => $shippingAddress,
                'latitude'         => $latitude,
                'longitude'        => $longitude,
            ];
            
            $orderModel->save($orderData);
            $orderId = $orderModel->insertID();
            $orderData['id'] = $orderId;
            
            foreach ($items as $item) {
                $orderDetailModel->save([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal']
                ]);
            }
            
            // Clean cart
            $cartItemModel->where('cart_id', $cart['id'])->delete();
            $cartModel->where('id', $cart['id'])->delete();

            // Generate Snap Token
            $snapToken = $this->generateMidtransSnapToken($orderData, $items);
            if ($snapToken) {
                $orderModel->update($orderId, ['snap_token' => $snapToken]);
                session()->setFlashdata('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
            } else {
                session()->setFlashdata('warning', 'Pesanan berhasil dibuat, namun gagal mendapatkan token pembayaran dari Midtrans. Anda dapat mencoba membayar kembali di Riwayat Pesanan.');
            }
        }
        
        return redirect()->to('/customer/orders');
    }

    private function generateMidtransSnapToken($order, $items = [])
    {
        $midtransConfig = new \Config\Midtrans();
        \Midtrans\Config::$serverKey = $midtransConfig->serverKey;
        \Midtrans\Config::$isProduction = $midtransConfig->isProduction;
        \Midtrans\Config::$isSanitized = $midtransConfig->isSanitized;
        \Midtrans\Config::$is3ds = $midtransConfig->is3ds;

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($order['user_id']);

        $itemDetails = [];
        foreach ($items as $item) {
            $itemDetails[] = [
                'id' => $item['product_id'],
                'price' => (int) $item['price'],
                'quantity' => (int) $item['quantity'],
                'name' => substr($item['product_name'] ?? 'Product', 0, 50)
            ];
        }

        // Add shipping fee if applicable
        if ($order['total_price'] > 0) {
            $itemsSubtotal = 0;
            foreach ($itemDetails as $detail) {
                $itemsSubtotal += $detail['price'] * $detail['quantity'];
            }
            $shippingMock = $order['total_price'] - $itemsSubtotal;
            if ($shippingMock > 0) {
                $itemDetails[] = [
                    'id' => 'SHIPPING',
                    'price' => (int) $shippingMock,
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim'
                ];
            }
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order['order_code'],
                'gross_amount' => (int) $order['total_price'],
            ],
            'customer_details' => [
                'first_name' => $user['full_name'] ?? 'Customer',
                'email' => $user['email'] ?? '',
            ]
        ];

        if (!empty($itemDetails)) {
            $params['item_details'] = $itemDetails;
        }

        try {
            return \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Snap Token generation failed for order code ' . $order['order_code'] . ': ' . $e->getMessage());
            return null;
        }
    }
}
