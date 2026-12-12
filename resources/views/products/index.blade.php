@extends('layouts.app')
@section('content')
<main class="section dashboard">
    <div class="dash-head"><div><p class="eyebrow">YOUR SPACE</p><h1>Hello, {{ auth()->user()->name }}!</h1><p class="muted">Manage the products you have posted.</p></div><a class="button" href="{{ route('products.create') }}">＋ Add product</a></div>
    <div class="table-wrap"><table><thead><tr><th>Product</th><th>Category</th><th>Variations</th><th>Starting price</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @forelse($products as $product)
        <tr><td><div class="table-product">@if($product->image_path)<img src="{{ Storage::url($product->image_path) }}" alt="">@elseif($product->image_url)<img src="{{ $product->image_url }}" alt="">@endif<span>{{ $product->name }}</span></div></td><td>{{ $product->category }}</td><td>{{ $product->variants->count() ?: '—' }}</td><td>₱{{ number_format($product->variants->isNotEmpty() ? $product->variants->min('price') : $product->price, 2) }}</td><td>{{ $product->status }}</td><td><a class="text-link" href="{{ route('products.edit', $product) }}">Edit</a><form class="inline" method="post" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Remove this product?')">@csrf @method('DELETE')<button class="delete">Remove</button></form></td></tr>
    @empty <tr><td colspan="6" class="empty">No products posted yet.</td></tr> @endforelse
    </tbody></table></div>
</main>
@endsection
