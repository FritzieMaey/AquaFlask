@extends('layouts.app')
@section('content')
@php
    $productImage = $product->image_path ? Storage::url($product->image_path) : ($product->image_url ?: asset('images/bottle-placeholder.svg'));
    $availableVariants = $product->variants->values();
@endphp
<main class="product-detail section">
    <a href="{{ route('home') }}#shop" class="back-link">← Back to collection</a>
    <div class="detail-layout">
        <div class="detail-image"><img src="{{ $productImage }}" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/bottle-placeholder.svg') }}'"></div>
        <div class="detail-info">
            <p class="eyebrow">{{ $product->category }}</p>
            <h1>{{ $product->name }}</h1>
            <p class="detail-description">{{ $product->description }}</p>
            @if($availableVariants->isNotEmpty())
                <div class="option-group"><label for="variant-picker">Choose size and color</label>
                    <div class="variant-choice-grid" id="variant-picker">
                        @foreach($availableVariants as $index => $variant)
                            <button type="button" class="variant-choice {{ $index === 0 ? 'selected' : '' }}" data-index="{{ $index }}" data-price="{{ $variant->price }}" data-stock="{{ $variant->stock }}" data-size="{{ $variant->size }}" data-color="{{ $variant->color }}">
                                <strong>{{ $variant->size }}</strong><span>{{ $variant->color }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="selected-variant"><div><span class="muted">Selected option</span><strong id="selected-label">{{ $availableVariants[0]->size }} · {{ $availableVariants[0]->color }}</strong></div><div class="selected-price" id="selected-price">₱{{ number_format($availableVariants[0]->price, 2) }}</div></div>
                <p class="stock-note" id="stock-note">{{ $availableVariants[0]->stock }} in stock</p>
            @else
                <div class="selected-variant"><span class="selected-price">₱{{ number_format($product->price, 2) }}</span></div>
                <p class="muted">{{ $product->size }}</p>
            @endif
            <div class="detail-note">Product variations are displayed for selection. Cart and checkout functionality can be added as a separate feature.</div>
        </div>
    </div>
</main>
@if($availableVariants->isNotEmpty())
<script>
(() => {
    const buttons = document.querySelectorAll('.variant-choice');
    const label = document.getElementById('selected-label');
    const price = document.getElementById('selected-price');
    const stock = document.getElementById('stock-note');
    buttons.forEach(button => button.addEventListener('click', () => {
        buttons.forEach(item => item.classList.remove('selected'));
        button.classList.add('selected');
        label.textContent = `${button.dataset.size} · ${button.dataset.color}`;
        price.textContent = '₱' + Number(button.dataset.price).toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        stock.textContent = `${button.dataset.stock} in stock`;
    }));
})();
</script>
@endif
@endsection
