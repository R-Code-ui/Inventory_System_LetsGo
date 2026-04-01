<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShareNavigationLinks
{
    public function handle(Request $request, Closure $next)
    {
        $links = [
            'suppliers' => [
                'index' => route('suppliers.index'),
                'create' => route('suppliers.create'),
            ],
            'products' => [
                'index' => route('products.index'),
                'create' => route('products.create'),
            ],
            'inventories' => [
                'index' => route('inventories.index'),
            ],
        ];

        Inertia::share('navigationLinks', $links);

        return $next($request);
    }
}
