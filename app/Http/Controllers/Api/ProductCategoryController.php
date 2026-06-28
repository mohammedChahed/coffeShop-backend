<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCategoryResource;
use App\Models\ProductCategory;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::with('children')
            ->whereNull('parent_id')
            ->withCount('products')
            ->get();

        return ProductCategoryResource::collection($categories);
    }

    public function show(ProductCategory $productCategory)
    {
        $productCategory->load('children', 'parent');

        return new ProductCategoryResource($productCategory);
    }
}
