<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    public function index()
    {
        $productModel = new \App\Models\ProductModel();
        $categoryModel = new \App\Models\CategoryModel();

        // Get filter inputs
        $search = $this->request->getGet('search');
        $category = $this->request->getGet('category');
        $sort = $this->request->getGet('sort');
        $priceRange = $this->request->getGet('price_range');

        $builder = $productModel->select('products.*, categories.name as category_name')
                                ->join('categories', 'categories.id = products.category_id');

        // Apply Search Filter
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('products.name', $search)
                    ->orLike('products.description', $search)
                    ->groupEnd();
        }

        // Apply Category Filter
        if (!empty($category)) {
            $builder->where('categories.id', $category);
        }

        // Apply Price Filter
        if (!empty($priceRange)) {
            if ($priceRange == 'under_100') {
                $builder->where('products.price <', 100000);
            } elseif ($priceRange == '100_500') {
                $builder->where('products.price >=', 100000)
                        ->where('products.price <=', 500000);
            } elseif ($priceRange == 'over_500') {
                $builder->where('products.price >', 500000);
            }
        }

        // Apply Sort
        if ($sort == 'price_asc') {
            $builder->orderBy('products.price', 'ASC');
        } elseif ($sort == 'price_desc') {
            $builder->orderBy('products.price', 'DESC');
        } elseif ($sort == 'popular') {
            $builder->orderBy('products.stock', 'ASC');
        } else {
            $builder->orderBy('products.id', 'DESC');
        }

        $data = [
            'products'      => $builder->paginate(12),
            'pager'         => $productModel->pager,
            'categories'    => $categoryModel->findAll(),
            'search'        => $search,
            'category_id'   => $category,
        ];

        return view('products/index', $data);
    }
}
