<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'category_id' => 'required|numeric',
        'name'        => 'required|min_length[3]|max_length[255]',
        'slug'        => 'required|is_unique[products.slug,id,{id}]',
        'price'       => 'required|numeric|greater_than_equal_to[0]',
        'stock'       => 'required|numeric|greater_than_equal_to[0]'
    ];
}
