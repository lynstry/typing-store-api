<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index(Request $request) {
        
        $search = $request->input('search');
        $products = Product::query()
        ->when($search, fn ($query) => $query->whereLike('name', "%{$search}%"))
        ->paginate(20)
        ->withQueryString();

        return ProductResource::collection($products);
    }
    
}
