<?php
namespace App\Controllers;
use App\Models\OrderModel;

class CashierController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'kasir') return redirect()->to('/login');
        return view('cashier/dashboard');
    }

    public function orders()
    {
        if (session()->get('role') !== 'kasir') return redirect()->to('/login');
        $orderModel = new OrderModel();
        $data['orders'] = $orderModel->select('orders.*, users.full_name as customer_name')
                                     ->join('users', 'users.id = orders.user_id')
                                     ->findAll();
        return view('cashier/orders/index', $data);
    }
}
