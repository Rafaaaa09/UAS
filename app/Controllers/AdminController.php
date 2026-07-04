<?php
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\OrderModel;

class AdminController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('/login');
        return view('admin/dashboard');
    }

    public function products()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('/login');
        $productModel = new ProductModel();
        $data['products'] = $productModel->select('products.*, categories.name as category_name')
                                         ->join('categories', 'categories.id = products.category_id')
                                         ->findAll();
        return view('admin/products/index', $data);
    }

    public function orders()
    {
        if (session()->get('role') !== 'admin') return redirect()->to('/login');
        $orderModel = new OrderModel();
        $data['orders'] = $orderModel->select('orders.*, users.full_name as customer_name')
                                     ->join('users', 'users.id = orders.user_id')
                                     ->orderBy('orders.id', 'DESC')
                                     ->findAll();
        return view('admin/orders/index', $data);
    }
}
