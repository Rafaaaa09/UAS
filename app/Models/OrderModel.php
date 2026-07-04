<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'order_code', 'total_price', 'status', 'snap_token', 'payment_status', 'shipping_address', 'latitude', 'longitude'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id'        => 'required|numeric',
        'order_code'     => 'required|is_unique[orders.order_code,id,{id}]',
        'total_price'    => 'required|numeric|greater_than_equal_to[0]',
        'status'         => 'required|string',
        'payment_status' => 'required|string',
        'snap_token'     => 'permit_empty|string'
    ];
}
