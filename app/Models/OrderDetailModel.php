<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderDetailModel extends Model
{
    protected $table            = 'order_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['order_id', 'product_id', 'quantity', 'price', 'subtotal'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'order_id'   => 'required|numeric',
        'product_id' => 'required|numeric',
        'quantity'   => 'required|numeric|greater_than[0]',
        'price'      => 'required|numeric|greater_than_equal_to[0]',
        'subtotal'   => 'required|numeric|greater_than_equal_to[0]'
    ];
}
