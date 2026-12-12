@extends('layouts.app')
@section('content')
<section class="hero"><div><p class="eyebrow">HYDRATE YOUR WAY</p><h1>Make every sip<br><em>count.</em></h1><p>Everyday hydration, made simple. Find your perfect bottle, tumbler, and more.</p><a class="button" href="#shop">Explore the collection</a></div><div class="hero-art"><div class="hero-bottle"></div></div></section>
<section id="shop" class="section">
    <div class="section-head"><div><p class="eyebrow">THE COLLECTION</p><h2>Find your everyday favorite</h2></div>
        <form class="filters" method="get"><input name="q" value="{{ request('q') }}" placeholder="Search products"><select name="category"><option value="">All categories</option>@foreach(['Water Bottle','Tumbler','Accessories','Merch'] as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select><button class="button dark">Search</button></form>
    </div>
    <div class="product-grid">
        @forelse($products as $product)
            @php $image = $product->image_path ? Storage::url($product->image_path) : ($product->image_url ?: asset('images/bottle-placeholder.svg')); @endphp
            <article class="product-card"><a href="{{ route('products.show', $product) }}" class="product-card-link">
                <div class="product-image"><img src="{{ $image }}" alt="{{ $product->name }}" onerror="this.src='{{ asset('images/bottle-placeholder.svg') }}'"><span class="tag">{{ $product->variants->isNotEmpty() ? $product->variants->count().' options' : ($product->size ?: $product->category) }}</span></div>
                <div class="product-info"><p class="muted">{{ $product->category }}</p><h3>{{ $product->name }}</h3><p class="desc">{{ $product->description }}</p><div class="product-bottom"><strong>From ₱{{ number_format($product->variants->isNotEmpty() ? $product->variants->min('price') : $product->price, 2) }}</strong><span class="text-link">View details ↗</span></div></div>
            </a></article>
        @empty <p class="empty">No products found.</p> @endforelse
    </div>
</section>
@endsection
