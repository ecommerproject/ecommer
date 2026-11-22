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
        <span class="product-category">{{ $product['category'] }}</span>
        <h3><a href="{{ route('store.products.show', $product['id']) }}" class="product-title-link">{{ $product['name'] }}</a></h3>
        <div class="product-meta">
            <span class="rating">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="#eab308"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7-6.3-4.6-6.3 4.6 2.3-7-6-4.6h7.6z"/></svg>
                <strong>{{ $product['rating'] }}</strong>
            </span>
            <span class="price">
                <strong>${{ number_format($product['price'], 2) }}</strong>
                @if ($product['old_price'] !== null)
                    <del>${{ number_format($product['old_price'], 2) }}</del>
                @endif
            </span>
        </div>
    </div>
</article>
