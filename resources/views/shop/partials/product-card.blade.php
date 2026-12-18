@php $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp

<a href="{{ route('shop.product', $product) }}" class="pcard">
    <div class="pcard-img">
        @if ($primary)
            <img src="{{ asset($primary->image_path) }}" alt="{{ $product->name }}" loading="lazy">
        @else
            📦
        @endif

        <div class="pcard-badges">
            @if (! $product->is_in_stock)
                <span class="badge badge-danger">Rupture</span>
            @elseif ($product->is_featured)
                <span class="badge badge-accent">★ Coup de cœur</span>
            @endif
        </div>
    </div>
    <div class="pcard-body">
        <p class="pcard-cat">{{ $product->category->name }}</p>
        <p class="pcard-name">{{ $product->name }}</p>
        <p class="pcard-price">
            @if ($product->has_variants)<small>dès</small>@endif{{ number_format($product->base_price, 0, ',', ' ') }} FCFA
        </p>
    </div>
</a>