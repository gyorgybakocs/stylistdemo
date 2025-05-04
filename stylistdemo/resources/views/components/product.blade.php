@props(['product'])

<div class="card mb-2" style="font-size: 0.8rem;">
    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}" style="max-height: 150px; object-fit: contain;">
    <div class="card-body p-2">
        <h6 class="card-title" style="font-size: 0.85rem; margin-bottom: 0.25rem;">{{ Str::limit($product->name, 50) }}</h6>

        <p class="card-text mb-1">
            @if($product->sale_price && $product->sale_price < $product->price)
                <span class="text-danger fw-bold">{{ number_format($product->sale_price, 0, ',', ' ') }} {{ $product->currency }}</span>
                <s class="text-muted ms-1">{{ number_format($product->price, 0, ',', ' ') }} {{ $product->currency }}</s>
                <span class="badge bg-danger ms-1">SALE!</span>
            @else
                <span class="fw-bold">{{ number_format($product->price, 0, ',', ' ') }} {{ $product->currency }}</span>
            @endif
        </p>

        <div class="relevance-section-placeholder mb-2" data-product-id="{{ $product->id }}">
        </div>

        <a href="{{ $product->product_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm w-100">
            Buy Now
        </a>
    </div>
</div>
