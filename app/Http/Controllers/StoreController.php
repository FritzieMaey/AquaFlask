<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('variants')
            ->where('status', 'Available')
            ->when($request->q, fn ($query) => $query->where(fn ($search) =>
                $search->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('description', 'like', '%' . $request->q . '%')
            ))
            ->when($request->category, fn ($query) => $query->where('category', $request->category))
            ->latest()
            ->get();

        return view('store.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'Available', 404);
        $product->load('variants');
        return view('store.show', compact('product'));
    }
}
