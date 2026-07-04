<?php
namespace App\Controllers;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel = new ProductModel();

        $data = [
            'categories' => $categoryModel->findAll(),
            'products'   => $productModel->orderBy('id', 'DESC')->limit(8)->findAll()
        ];

        return view('frontend/home', $data);
    }

    public function productList()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();
        
        $data = [
            'categories' => $categoryModel->findAll(),
            'products'   => $productModel->findAll()
        ];
        return view('frontend/products', $data);
    }

    public function productDetail($id)
    {
        $productModel = new ProductModel();
        
        $data = [
            'product' => $productModel->select('products.*, categories.name as category_name')
                                      ->join('categories', 'categories.id = products.category_id')
                                      ->find($id)
        ];
        return view('frontend/product_detail', $data);
    }
}