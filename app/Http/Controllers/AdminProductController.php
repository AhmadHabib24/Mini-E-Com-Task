<?php
// app/Http/Controllers/AdminProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
     
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();
        return view('admin.products.index', compact('products'));
    }

    public function approve(Product $product)
    {
        $this->productService->approveProduct($product);
        return redirect()->back()->with('success', 'Product approved successfully!');
    }

    public function reject(Product $product)
    {
        $this->productService->rejectProduct($product);
        return redirect()->back()->with('success', 'Product rejected successfully!');
    }
}