@extends('layouts.app')

@section('content')
<main class="auth-wrap">
    <section class="auth-card wide product-form-card">
        <p class="eyebrow">PRODUCT MANAGEMENT</p>
        <h1>{{ $product->exists ? 'Edit product' : 'Add a product' }}</h1>
        <p class="muted">Add the product information, then list every available size and color combination.</p>

        @php
            $savedVariants = $product->exists && $product->variants->isNotEmpty()
                ? $product->variants->map(fn ($v) => ['size' => $v->size, 'color' => $v->color, 'price' => $v->price, 'stock' => $v->stock])->all()
                : [['size' => old('size', $product->size ?? ''), 'color' => 'Standard', 'price' => old('price', $product->price ?? ''), 'stock' => 0]];
            $formVariants = old('variants', $savedVariants);
            $currentImage = $product->image_path ? Storage::url($product->image_path) : $product->image_url;
        @endphp

        <form method="post" enctype="multipart/form-data" class="form" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
            @csrf
            @if($product->exists) @method('PUT') @endif

            <label>Product name
                <input name="name" value="{{ old('name', $product->name) }}" placeholder="e.g. AquaFlask Lumina Collection" required>
            </label>

            <div class="two">
                <label>Category
                    <select name="category" required>
                        @foreach(['Water Bottle', 'Tumbler', 'Accessories', 'Merch'] as $category)
                            <option value="{{ $category }}" @selected(old('category', $product->category) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Status
                    <select name="status" required>
                        <option value="Available" @selected(old('status', $product->status ?? 'Available') === 'Available')>Available</option>
                        <option value="Unavailable" @selected(old('status', $product->status) === 'Unavailable')>Unavailable</option>
                    </select>
                </label>
            </div>

            <label>Description
                <textarea name="description" rows="4" placeholder="Describe the product..." required>{{ old('description', $product->description) }}</textarea>
            </label>

            <div class="upload-panel">
                <label for="product-image">Product image</label>
                <input id="product-image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                <small>JPG, PNG, or WEBP. Maximum file size: 5 MB.</small>
                <div class="image-preview-wrap" id="image-preview-wrap" @if(!$currentImage) hidden @endif>
                    <img id="image-preview" src="{{ $currentImage ?: '' }}" alt="Product image preview">
                    <span>Image preview</span>
                </div>
            </div>

            <div class="variant-heading">
                <div><p class="eyebrow">PRODUCT OPTIONS</p><h2>Sizes, colors & pricing</h2></div>
                <button type="button" class="button outline-button" id="add-variant">＋ Add variation</button>
            </div>
            <p class="muted">Add one row for each combination, such as 18oz + Coastal Mist.</p>

            <div id="variant-list" class="variant-list">
                @foreach($formVariants as $index => $variant)
                    <div class="variant-row">
                        <div class="variant-row-title"><strong>Variation <span class="variant-number">{{ $index + 1 }}</span></strong>@if($index > 0)<button type="button" class="remove-variant">Remove</button>@endif</div>
                        <div class="variant-fields">
                            <label>Size (oz)<input name="variants[{{ $index }}][size]" value="{{ $variant['size'] ?? '' }}" placeholder="18oz" required></label>
                            <label>Color<input name="variants[{{ $index }}][color]" value="{{ $variant['color'] ?? '' }}" placeholder="Coastal Mist" required></label>
                            <label>Price (₱)<input type="number" name="variants[{{ $index }}][price]" value="{{ $variant['price'] ?? '' }}" min="0" step="0.01" placeholder="890.00" required></label>
                            <label>Stock<input type="number" name="variants[{{ $index }}][stock]" value="{{ $variant['stock'] ?? 0 }}" min="0" step="1" required></label>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="button full" type="submit">{{ $product->exists ? 'Update product' : 'Save product' }}</button>
            <a class="cancel" href="{{ route('dashboard') }}">Cancel</a>
        </form>
    </section>
</main>

<script>
(() => {
    const list = document.getElementById('variant-list');
    const addButton = document.getElementById('add-variant');
    const imageInput = document.getElementById('product-image');
    const preview = document.getElementById('image-preview');
    const previewWrap = document.getElementById('image-preview-wrap');
    let nextIndex = {{ count($formVariants) }};

    addButton.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.innerHTML = `
            <div class="variant-row-title"><strong>Variation <span class="variant-number"></span></strong><button type="button" class="remove-variant">Remove</button></div>
            <div class="variant-fields">
                <label>Size (oz)<input name="variants[${nextIndex}][size]" placeholder="18oz" required></label>
                <label>Color<input name="variants[${nextIndex}][color]" placeholder="Coastal Mist" required></label>
                <label>Price (₱)<input type="number" name="variants[${nextIndex}][price]" min="0" step="0.01" placeholder="890.00" required></label>
                <label>Stock<input type="number" name="variants[${nextIndex}][stock]" value="0" min="0" step="1" required></label>
            </div>`;
        list.appendChild(row);
        nextIndex++;
        refreshVariantNumbers();
    });

    list.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-variant')) {
            event.target.closest('.variant-row').remove();
            refreshVariantNumbers();
        }
    });

    function refreshVariantNumbers() {
        list.querySelectorAll('.variant-row').forEach((row, index) => {
            row.querySelector('.variant-number').textContent = index + 1;
        });
    }

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        previewWrap.hidden = false;
    });
})();
</script>
@endsection
