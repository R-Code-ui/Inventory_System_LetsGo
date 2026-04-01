<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\InventoryRequest;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = \App\Models\Inventory::with('product')->paginate(10);
        return Inertia::render('Inventories/Index', ['inventories' => $inventories]);
    }

    public function edit(Product $product)
    {
        $inventory = $product->inventory;
        return Inertia::render('Inventories/Edit', [
            'product' => $product,
            'inventory' => $inventory,
        ]);
    }

    public function update(InventoryRequest $request, Product $product)
    {
        $inventory = $product->inventory;

        // If inventory doesn't exist, create it (safety)
        if (!$inventory) {
            $product->inventory()->create($request->validated());
        } else {
            $inventory->update($request->validated());
        }

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory updated successfully.');
    }
}
