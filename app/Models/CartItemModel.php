<?php
namespace App\Models;
use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table            = 'cart_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['cart_id', 'product_id', 'quantity', 'subtotal'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'cart_id'    => 'required|numeric',
        'product_id' => 'required|numeric',
        'quantity'   => 'required|numeric|greater_than[0]',
        'subtotal'   => 'required|numeric|greater_than_equal_to[0]'
    ];
}
