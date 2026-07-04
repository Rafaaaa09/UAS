<?php
namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel = new ProductModel();

        // Get all categories
        $categories = $categoryModel->findAll();

        // Calculate product count for each category
        foreach ($categories as &$cat) {
            $cat['product_count'] = $productModel->where('category_id', $cat['id'])->countAllResults();
        }

        $data['categories'] = $categories;

        return view('categories/index', $data);
    }
}
