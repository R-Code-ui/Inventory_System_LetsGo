<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['supplier', 'inventory'])
            ->active()
            ->when($request->supplier_id, fn($q) => $q->where('supplier_id', $request->supplier_id))
            ->when($request->min_price, fn($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->max_price, fn($q) => $q->where('price', '<=', $request->max_price))
            ->paginate($request->per_page ?? 15);

        return ProductResource::collection($products);
    }

    public function show(Product $product)
    {
        $product->load(['supplier', 'inventory']);
        return new ProductResource($product);
    }
}
