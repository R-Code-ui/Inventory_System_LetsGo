<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Http\Requests\ProductRequest;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['supplier', 'inventory'])->paginate(10);
        return Inertia::render('Products/Index', ['products' => $products]);
    }

    public function create()
    {
        $suppliers = Supplier::all(['id', 'name']);
        return Inertia::render('Products/Create', ['suppliers' => $suppliers]);
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());
        // Automatically create inventory record
        $product->inventory()->create(['quantity' => 0]);
        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $suppliers = Supplier::all(['id', 'name']);
        $product->load('inventory');
        return Inertia::render('Products/Edit', [
            'product' => $product,
            'suppliers' => $suppliers,
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
