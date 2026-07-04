<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class CustomerController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        return view('customer/dashboard');
    }

    public function orders()
    {
        if (session()->get('role') !== 'customer') return redirect()->to('/login');
        
        $orderModel = new OrderModel();
        $orderDetailModel = new OrderDetailModel();
        
        $userId = session()->get('id');
        $orders = $orderModel->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
        
        $updatedOrders = [];
        foreach ($orders as $order) {
            // Auto generate snap_token if missing for pending orders
            if ($order['payment_status'] === 'pending' && empty($order['snap_token'])) {
                $items = $orderDetailModel->select('order_details.*, products.name as product_name, products.price')
                    ->join('products', 'products.id = order_details.product_id')
                    ->where('order_id', $order['id'])->findAll();
                    
                $snapToken = $this->generateMidtransSnapToken($order, $items);
                if ($snapToken) {
                    $order['snap_token'] = $snapToken;
                    $orderModel->update($order['id'], ['snap_token' => $snapToken]);
                } else {
                    log_message('error', 'Auto-generation of Midtrans Snap Token failed for Order ID ' . $order['id']);
                }
            }
            $updatedOrders[] = $order;
        }
        
        $midtransConfig = new \Config\Midtrans();
        
        $data['orders'] = $updatedOrders;
        $data['midtransClientKey'] = $midtransConfig->clientKey;
        
        return view('customer/orders/index', $data);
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
            log_message('error', 'Midtrans Auto-generation Snap Token failed for order code ' . $order['order_code'] . ': ' . $e->getMessage());
            return null;
        }
    }
}
