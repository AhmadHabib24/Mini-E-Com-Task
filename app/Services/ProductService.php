<?php
// app/Services/ProductService.php

namespace App\Services;

use App\Events\ProductCreated;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProductService
{
    public function createProduct(array $data)
    {
        $data['vendor_id'] = Auth::id();
        $data['product_code'] = generateProductCode();
        
        $product = Product::create($data);
        
        // Trigger event
        event(new ProductCreated($product));
        
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }

    public function getVendorProducts()
    {
        return Product::where('vendor_id', Auth::id())->get();
    }

    public function getAllProducts()
    {
        return Product::with('vendor')->get();
    }

    public function approveProduct(Product $product)
    {
        $product->update(['status' => 'approved']);
        return $product;
    }

    public function rejectProduct(Product $product)
    {
        $product->update(['status' => 'rejected']);
        return $product;
    }

    public function getApprovedProducts()
    {
        return Product::where('status', 'approved')->with('vendor')->get();
    }
}