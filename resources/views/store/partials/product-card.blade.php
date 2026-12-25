@once
<style>
    .product-card {
        border-radius: 22px !important;
        border: 1px solid rgba(16, 41, 31, 0.08) !important;
        background: #ffffff !important;
        box-shadow: 0 4px 18px rgba(16, 41, 31, 0.04) !important;
        overflow: hidden !important;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease !important;
    }
    .product-card:hover {
        transform: translateY(-5px) !important;
        border-color: rgba(201, 156, 77, 0.45) !important;
        box-shadow: 0 18px 36px rgba(16, 41, 31, 0.1) !important;
    }
    .product-card .product-image-wrap {
        margin: 8px 8px 0 !important;
        border-radius: 16px !important;
        overflow: hidden !important;
        background: #f4f6f4 !important;
    }
    .product-card .product-image {
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1) !important;
    }
    .product-card:hover .product-image {
        transform: scale(1.06) !important;
    }
    .product-card .favorite-button {
        background: transparent !important;
        backdrop-filter: none !important;
        border: none !important;
        box-shadow: none !important;
    }
    .product-card .favorite-button svg {
        filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.35));
    }
    .product-card .product-info {
        padding: 12px 14px 14px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }
    .product-card .product-info-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .product-card .product-category {
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em !important;
        text-transform: uppercase !important;
        color: #245943 !important;
        background: rgba(36, 89, 67, 0.08);
        padding: 3px 9px;
        border-radius: 999px;
        margin: 0 !important;
        border: none !important;
    }
    .product-card .product-meta {
        border-top: none !important;
        padding-top: 0 !important;
        margin-top: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
    }
    .product-card .price {
        display: inline-flex !important;
        align-items: baseline !important;
        gap: 6px !important;
    }
    .product-card .price strong {
        font-size: 1.08rem !important;
        font-weight: 800 !important;
        color: #10291f !important;
        letter-spacing: -0.01em !important;
    }
    .product-card .price del {
        font-size: 0.8rem !important;
        color: #9ca3af !important;
    }
    .product-card .card-view-arrow {
        width: 30px;
        height: 30px;
        border-radius: 999px;
        background: rgba(16, 41, 31, 0.06);
        color: #10291f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }
    .product-card:hover .card-view-arrow {
        background: #10291f;
        color: #ffffff;
        transform: translateX(2px);
    }
</style>
@endonce
<article class="product-card" data-product-id="{{ $product['id'] }}" data-order="{{ $product['order'] }}" data-price="{{ $product['price'] }}" data-rating="{{ $product['rating'] }}" data-category="{{ $product['filter_key'] }}" data-search="{{ $product['name'] }} {{ $product['category'] }}" {{ !empty($isHidden) ? 'hidden' : '' }}>
    <div class="product-image-wrap">
        <a href="{{ route('store.products.show', $product['id']) }}" class="product-image-link" aria-label="{{ $product['name'] }}">
            <img
                class="product-image"
                src="{{ $product['image'] }}"
                alt="{{ $product['name'] }}"
                loading="lazy"
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=640&q=85';"
            >
        </a>
        @if ($product['badge'])
            @php
                $isDiscount = str_contains($product['badge'], '%') || str_contains($product['badge'], '-');
                $badgeLabel = $product['badge'];
                if ($badgeLabel === 'best_seller') {
                    $badgeLabel = app()->getLocale() === 'km' ? 'លក់ដាច់បំផុត' : 'Best Seller';
                } elseif ($badgeLabel === 'popular') {
                    $badgeLabel = app()->getLocale() === 'km' ? 'ពេញនិយម' : 'Popular';
                }
                $cleanLabel = trim(preg_replace('/[^\p{L}\p{N}\s\-\%\.\,\/\(\)]+/u', '', $badgeLabel));
            @endphp
            <span class="product-badge {{ $isDiscount ? 'discount-badge' : 'highlight-badge' }}">
                @if ($isDiscount)
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <circle cx="7" cy="7" r="1.5"></circle>
                    </svg>
                @else
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                @endif
                <span>{{ $cleanLabel }}</span>
            </span>
        @endif
        <button class="favorite-button" type="button" aria-label="{{ $translations['js']['add_favorite'] }}" data-label-add="{{ $translations['js']['add_favorite'] }}" data-label-remove="{{ $translations['js']['remove_favorite'] }}" aria-pressed="false" title="{{ $translations['js']['add_favorite'] }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5.1-8.8 10-8.8 10s-8.8-4.9-8.8-10a4.6 4.6 0 0 1 8.8-1.9 4.6 4.6 0 0 1 8.8 1.9Z"></path></svg>
        </button>
        <button class="quick-add" type="button" data-id="{{ $product['id'] }}" data-price="{{ $product['price'] }}" data-name="{{ $product['name'] }}" data-image="{{ $product['image'] }}" onclick="if(window.handleProductCardAdd){ window.handleProductCardAdd(this, event, '{{ $product['id'] }}', '{{ addslashes($product['name']) }}', {{ $product['price'] }}, '{{ $product['image'] }}'); } else if(window.storeAddToCart){ event.preventDefault(); event.stopPropagation(); window.storeAddToCart('{{ $product['id'] }}', '{{ addslashes($product['name']) }}', {{ $product['price'] }}, 1, '{{ $product['image'] }}'); }" aria-label="{{ $translations['cart']['add'] }}">
            <span class="quick-add-shine" aria-hidden="true"></span>
            <span class="quick-add-icon-box" aria-hidden="true">
                <svg class="cart-icon-svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1.3"></circle>
                    <circle cx="19" cy="21" r="1.3"></circle>
                    <path d="M2.5 3h3l2.4 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.5l1.9-8.3H6.2"></path>
                </svg>
                <svg class="check-icon-svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </span>
            <span class="quick-add-text">{{ $translations['cart']['add'] }}</span>
        </button>
    </div>
    <div class="product-info">
        <div class="product-info-top">
            <span class="product-category">{{ $product['category'] }}</span>
            <span class="rating">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="#eab308"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7-6.3-4.6-6.3 4.6 2.3-7-6-4.6h7.6z"/></svg>
                <strong>{{ $product['rating'] }}</strong>
            </span>
        </div>
        <div class="product-meta">
            <span class="price">
                <strong>${{ number_format($product['price'], 2) }}</strong>
                @if ($product['old_price'] !== null)
                    <del>${{ number_format($product['old_price'], 2) }}</del>
                @endif
            </span>
            <a href="{{ route('store.products.show', $product['id']) }}" class="card-view-arrow" aria-label="View {{ $product['name'] }}">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>
</article>
