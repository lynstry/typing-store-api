<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index() {
        $perPageItems = Product::paginate(20);
        $list = ProductResource::collection($perPageItems);

        return $list;
    }
    
}
