<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in(['Available', 'Unavailable'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size' => ['required', 'string', 'max:30'],
            'variants.*.color' => ['required', 'string', 'max:80'],
            'variants.*.price' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function index()
    {
        $products = Product::with('variants')->where('user_id', Auth::id())->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $variants = $data['variants'];
        unset($data['variants']);

        $data['user_id'] = Auth::id();
        $data['size'] = $variants[0]['size'];
        $data['price'] = collect($variants)->min('price');
        $data['image_url'] = null;
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $product->variants()->createMany($variants);

        return redirect()->route('dashboard')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);
        $product->load('variants');
        return view('products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);
        $data = $request->validate($this->rules());
        $variants = $data['variants'];
        unset($data['variants']);

        $data['size'] = $variants[0]['size'];
        $data['price'] = collect($variants)->min('price');
        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        $product->variants()->delete();
        $product->variants()->createMany($variants);

        return redirect()->route('dashboard')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();
        return redirect()->route('dashboard')->with('success', 'Product removed.');
    }

    private function authorizeProduct(Product $product): void
    {
        abort_unless((int) $product->user_id === (int) Auth::id(), 403);
    }
}
