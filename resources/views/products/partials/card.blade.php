@php
    $isFree = $product['is_free'];
    $priceInr = \App\Support\Money::priceFor($product, 'INR');
    $priceUsd = \App\Support\Money::priceFor($product, 'USD');
    $compareInr = \App\Support\Money::compareFor($product, 'INR');
    $compareUsd = \App\Support\Money::compareFor($product, 'USD');
    $discountInr = $compareInr > $priceInr && $compareInr > 0
        ? (int) round((1 - $priceInr / $compareInr) * 100)
        : 0;
    $discountUsd = $compareUsd > $priceUsd && $compareUsd > 0
        ? (int) round((1 - $priceUsd / $compareUsd) * 100)
        : 0;
@endphp
<article class="ep-product-card {{ $product['is_featured'] ? 'ep-product-card--featured' : '' }}"
         data-product-card
         data-title="{{ strtolower($product['title'] . ' ' . $product['tagline'] . ' ' . implode(' ', $product['tech'] ?? [])) }}"
         data-category="{{ $product['category_slug'] ?? \Illuminate\Support\Str::slug($product['category']) }}"
         data-price-inr="{{ $priceInr }}"
         data-price-usd="{{ $priceUsd }}"
         data-featured="{{ $product['is_featured'] ? '1' : '0' }}">
    <div class="ep-product-card__top">
        <span class="ep-product-card__icon" aria-hidden="true">{{ $product['icon'] }}</span>
        <div class="ep-product-card__badges">
            @if (! empty($product['rating']))
                <span class="mono" style="font-size:0.72rem;color:#eab308;display:inline-flex;align-items:center;gap:3px;" title="{{ $product['rating'] }} rating">
                    ★ <strong style="color:var(--ep-ink);">{{ number_format($product['rating'], 1) }}</strong>
                </span>
            @endif
            @if (! empty($product['badge']))
                <span class="ep-product-card__badge">{{ $product['badge'] }}</span>
            @endif
        </div>
    </div>

    <p class="ep-product-card__cat">{{ $product['category'] }}</p>
    <h3 class="ep-product-card__title">
        <a href="{{ route('products.show', $product['slug']) }}">{{ $product['title'] }}</a>
    </h3>
    <p class="ep-product-card__tagline">{{ $product['tagline'] }}</p>

    <ul class="ep-product-card__checks">
        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> <span>Production-Ready Code &amp; Workflows</span></li>
        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> <span>Architecture Docs &amp; Setup Guide</span></li>
        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> <span>Commercial License · Instant Download</span></li>
    </ul>

    <ul class="ep-product-card__tech">
        @foreach (array_slice($product['tech'], 0, 3) as $tech)
            <li>{{ $tech }}</li>
        @endforeach
    </ul>

    <div class="ep-product-card__price-row">
        <div class="ep-product-card__price">
            @include('products.partials.price', ['product' => $product])
        </div>
        @if ($discountUsd > 0)
            <span class="ep-product-card__save" data-cur="USD">Save {{ $discountUsd }}%</span>
        @endif
        @if ($discountInr > 0)
            <span class="ep-product-card__save" data-cur="INR">Save {{ $discountInr }}%</span>
        @endif
    </div>

    <div class="ep-product-card__actions">
        <a href="{{ route('products.checkout.single', $product['slug']) }}" class="btn-ep-accent btn-ep-sm" style="flex:1;">
            {{ $isFree ? 'Download Free' : 'Buy Now →' }}
        </a>
        <button type="button" class="btn-ep-secondary btn-ep-sm" data-add-cart="{{ $product['slug'] }}">+ Cart</button>
    </div>
    <a class="ep-product-card__details" href="{{ route('products.show', $product['slug']) }}">
        <span>View full specs &amp; deliverables</span>
        <span aria-hidden="true">→</span>
    </a>
</article>
