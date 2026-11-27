<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('sku', 'like', "%{$keyword}%");
                });
            })
            ->when(
                $request->filled('category') && is_numeric($request->input('category')),
                fn ($q) => $q->where('category_id', (int) $request->input('category'))
            )
            ->when(
                $request->filled('min_price') && is_numeric($request->input('min_price')),
                fn ($q) => $q->where('price', '>=', (float) $request->input('min_price'))
            )
            ->when(
                $request->filled('max_price') && is_numeric($request->input('max_price')),
                fn ($q) => $q->where('price', '<=', (float) $request->input('max_price'))
            )
            ->when(
                $request->boolean('ready'),
                fn ($q) => $q->where('stock', '>', 0)
            );

        $products = match ($request->input('sort')) {
            'price_asc' => $products->orderBy('price', 'asc'),
            'price_desc' => $products->orderBy('price', 'desc'),
            'name' => $products->orderBy('name', 'asc'),
            default => $products->orderByDesc('id'),
        };

        $queryParams = array_filter(
            $request->query(),
            fn ($value) => $value !== null && $value !== ''
        );

        return view('shop.index', [
            'products' => $products->paginate(12)->appends($queryParams),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless((bool) $product->is_active, 404);

        $product->load('category');

        return view('shop.show', compact('product'));
    }
}