<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10291f">
    <meta name="description" content="{{ $translations['meta']['description'] }}">
    <title>@yield('title', $translations['meta']['title'])</title>
    <!-- Brand Favicons & Icons -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v={{ filemtime(public_path('css/store.css')) }}">
    <script>window.storeTranslations = @json($translations['js']);</script>
    <script src="{{ asset('js/store.js') }}?v={{ filemtime(public_path('js/store.js')) }}" defer></script>
</head>
<body>
    <!-- Enhanced Top Announcement & Utility Bar -->
    <div class="announcement">
        <div class="container announcement-inner">
            <!-- Left: Luxury Welcome Message -->
            <div class="announcement-welcome-box">
                <span class="welcome-text-content">
                    {{ $locale === 'km' ? 'សូមស្វាគមន៍មកកាន់ Collection Trend • ហាងទំនិញអនឡាញទាន់សម័យ' : 'Welcome to Collection Trend • Modern Lifestyle Collections' }}
                </span>
            </div>

            <!-- Right: Interactive Actions & Utilities -->
            <div class="announcement-actions">
                <!-- Promo Code Quick Copy -->
                <button type="button" class="announcement-coupon-btn" onclick="copyPromoCode('{{ $storeSettings['announcement_promo'] ?? 'DARA2026' }}', this)" title="ចុចដើម្បីចម្លងកូដប័ណ្ណ">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><circle cx="12" cy="12" r="1.5"></circle></svg>
                    <span class="coupon-label">{{ $locale === 'km' ? 'កូដ' : 'Code' }}:</span>
                    <strong class="coupon-code">{{ $storeSettings['announcement_promo'] ?? 'DARA2026' }}</strong>
                    <span class="copy-hint" id="couponHint">{{ $locale === 'km' ? 'ចម្លង' : 'Copy' }}</span>
                </button>

                <!-- Hotline Phone Link -->
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $storeSettings['contact_phone'] ?? '0714504547') }}" class="announcement-utility-link topbar-hotline" title="ទាក់ទងផ្នែកបម្រើអតិថិជន">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <span>{{ $storeSettings['contact_phone'] ?? '071 450 4547' }}</span>
                </a>

                <!-- Track Order Quick Button -->
                <button type="button" class="announcement-utility-link track-order-btn" onclick="openTrackOrderModal()" title="តាមដានកញ្ចប់ទំនិញរបស់អ្នក">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                    <span>{{ $locale === 'km' ? 'តាមដានការកម្មង់' : 'Track Order' }}</span>
                </button>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-main">
            <button class="icon-button menu-toggle" id="mobileMenuToggle" type="button" onclick="toggleMobileNav(event)" aria-label="{{ $translations['nav']['label'] }}" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <a class="brand" href="{{ route('store.home') }}" aria-label="Collection Trend">
                <span class="brand-mark brand-emblem" aria-hidden="true">
                    <svg viewBox="0 0 36 36" width="38" height="38" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="36" height="36" rx="10" fill="url(#ctLogoGrad)"/>
                        <path d="M12.5 14V11.5C12.5 8.46243 14.9624 6 18 6C21.0376 6 23.5 8.46243 23.5 11.5V14" stroke="#E2C482" stroke-width="2" stroke-linecap="round"/>
                        <path d="M9.5 14H26.5L25.3 26.5C25.1 28.2 23.7 29.5 22 29.5H14C12.3 29.5 10.9 28.2 10.7 26.5L9.5 14Z" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M14.5 19.5L17.2 22.2L22 17.4" stroke="#E2C482" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <defs>
                            <linearGradient id="ctLogoGrad" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#173E2C"/>
                                <stop offset="1" stop-color="#10291F"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
                <div class="brand-copy">
                    <div class="brand-copy-title">Collection<span>Trend</span></div>
                    <small class="brand-sub-tag">STORE &amp; LIVING</small>
                </div>
            </a>

            <!-- Search Bar Wrapper -->
            <div class="search-box-wrapper">
                @php
                    $selectedCat = request('category', 'all');
                    $selectedCatLabel = $selectedCat !== 'all'
                        ? ($translations['categories'][$selectedCat] ?? ucfirst($selectedCat))
                        : ($translations['categories']['all'] ?? 'All Categories');
                @endphp
                <form class="search-box" action="{{ route('store.products') }}" method="GET" role="search" id="headerSearchForm">
                    <div class="search-category-select" id="headerCatDropdown">
                        <input type="hidden" name="category" id="searchCategoryInput" value="{{ $selectedCat }}">
                        <button type="button" class="search-cat-trigger" id="searchCatBtn" onclick="toggleHeaderCatMenu(event)" aria-haspopup="listbox" aria-expanded="false">
                            <span id="searchCatLabel">{{ $selectedCatLabel }}</span>
                            <svg class="search-cat-chevron" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div class="search-cat-menu" id="searchCatMenu" role="listbox" style="display: none;">
                            <button type="button" class="search-cat-option {{ $selectedCat === 'all' ? 'is-active' : '' }}" data-value="all" onclick="selectHeaderCategory('all', this)">
                                <span>{{ $translations['categories']['all'] ?? 'All Categories' }}</span>
                                <svg class="opt-check" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            @foreach(config('store.categories') as $cat)
                                <button type="button" class="search-cat-option {{ $selectedCat === $cat ? 'is-active' : '' }}" data-value="{{ $cat }}" onclick="selectHeaderCategory('{{ $cat }}', this)">
                                    <span>{{ $translations['categories'][$cat] ?? ucfirst($cat) }}</span>
                                    <svg class="opt-check" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <input type="search" name="q" id="store-search" value="{{ request('q') }}" placeholder="{{ $translations['search']['placeholder'] }}" aria-label="{{ $translations['search']['label'] }}" autocomplete="off">
                    <button type="submit" class="search-submit-btn" aria-label="{{ $translations['search']['button'] }}">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </form>
            </div>

            <!-- Right Header Actions -->
            <div class="header-actions">

                <!-- Account Dropdown Menu -->
                <div class="account-dropdown-wrapper">
                    <button type="button" class="account-pill-button" onclick="handleAccountButtonClick(event)" aria-expanded="false" title="Account Menu">
                        <div class="account-avatar-circle">
                            @if(auth()->check() && auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="account-avatar-img" referrerpolicy="no-referrer">
                            @else
                                @if(auth()->check())
                                    <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                @else
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                @endif
                            @endif
                            @if(auth()->check())
                                <span class="avatar-online-dot"></span>
                            @endif
                        </div>
                        <div class="account-text-wrap">
                            <small>{{ auth()->check() ? ($locale === 'km' ? 'សួស្តី,' : 'Hello,') : ($locale === 'km' ? 'សូមស្វាគមន៍' : 'Welcome') }}</small>
                            <strong>{{ auth()->check() ? auth()->user()->name : ($locale === 'km' ? 'ចូលគណនី' : 'Sign In') }}</strong>
                        </div>
                        <svg class="account-chevron" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="account-dropdown-menu" id="accountDropdownMenu" style="display: none;">
                        @if(auth()->check())
                            <div class="account-menu-profile-card">
                                <div class="menu-avatar-wrap">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="menu-avatar-img">
                                    @else
                                        <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="menu-online-badge"></span>
                                </div>
                                <div class="menu-profile-details">
                                    <h4 class="menu-user-name">{{ auth()->user()->name }}</h4>
                                    <span class="menu-user-email">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                            <div class="account-menu-list">
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="account-menu-item" style="background: #f0fdf4;">
                                        <span class="menu-item-icon icon-profile" style="color: #16a34a;">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                        </span>
                                        <div class="menu-item-content">
                                            <strong style="color: #166534;">Admin Dashboard</strong>
                                            <small>{{ $locale === 'km' ? 'ផ្ទាំងគ្រប់គ្រងទំនិញ និងការបញ្ជាទិញ' : 'Store Management' }}</small>
                                        </div>
                                        <span class="menu-item-arrow" style="color: #16a34a;">↗</span>
                                    </a>
                                @endif
                                <a href="{{ route('account.show') }}" class="account-menu-item">
                                    <span class="menu-item-icon icon-profile">
                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    </span>
                                    <div class="menu-item-content">
                                        <strong>{{ $translations['nav']['account'] ?? 'គណនីរបស់ខ្ញុំ' }}</strong>
                                        <small>{{ $locale === 'km' ? 'ព័ត៌មានផ្ទាល់ខ្លួន និងអាសយដ្ឋាន' : 'Personal profile' }}</small>
                                    </div>
                                    <span class="menu-item-arrow">›</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="account-menu-item logout-btn">
                                        <span class="menu-item-icon icon-logout">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                        </span>
                                        <div class="menu-item-content">
                                            <strong>{{ $translations['nav']['logout'] ?? 'ចាកចេញ' }}</strong>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="account-menu-guest-header">
                                <span class="guest-icon">👋</span>
                                <div>
                                    <h4>{{ $locale === 'km' ? 'សូមស្វាគមន៍មកកាន់ Collection Trend' : 'Welcome to Collection Trend' }}</h4>
                                    <p>{{ $locale === 'km' ? 'ចូលគណនីដើម្បីបញ្ជាទិញ និងទទួលបានការបញ្ចុះតម្លៃ' : 'Sign in to manage orders and claim member rewards' }}</p>
                                </div>
                            </div>
                            <div class="guest-cta-buttons">
                                <a href="{{ route('login') }}" class="guest-btn-signin" onclick="openLoginModal(event)">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                                    <span>{{ $translations['nav']['login'] ?? 'ចូលគណនី' }}</span>
                                </a>
                                <a href="{{ route('register') }}" class="guest-btn-register">
                                    <span>{{ $translations['nav']['register'] ?? 'បង្កើតគណនី' }}</span>
                                    <span class="guest-bonus-tag">+$15</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Cart Pill Button -->
                <button class="cart-pill-button" id="headerCartBtn" type="button" onclick="openCartDrawer()" aria-label="Shopping Cart">
                    <span class="cart-icon-wrap">
                        <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        <span class="cart-count" id="headerCartCount">0</span>
                    </span>
                    <span class="cart-info-wrap">
                        <small>{{ $locale === 'km' ? 'កន្ត្រកទំនិញ' : 'Cart' }}</small>
                        <strong class="cart-total" id="headerCartTotal">$0.00</strong>
                    </span>
                </button>
            </div>
        </div>

        <!-- Primary Horizontal Navigation Bar -->
        <nav class="main-nav" aria-label="Main Navigation">
            <div class="container nav-inner">
                <!-- Category Mega Dropdown Trigger -->
                <div class="nav-category-dropdown-wrapper">
                    <button type="button" class="nav-category-trigger-btn" id="navCategoryTriggerBtn" onclick="toggleCategoryMegaMenu(event)" aria-expanded="false">
                        <span class="nav-category-hamburger"><span></span><span></span><span></span></span>
                        <span>{{ $translations['sidebar']['categories'] ?? 'ប្រភេទទំនិញទាំងអស់' }}</span>
                        <svg class="nav-category-chevron" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </button>
                    <!-- Mega Menu Dropdown -->
                    @php
                        $megaCategoryMeta = [
                            'perfumes' => [
                                'km_sub' => 'ទឹកអប់ប្រណីត និងក្លិនក្រអូបជាប់បានយូរ',
                                'en_sub' => 'Luxury fragrances & long-lasting mists',
                                'color' => 'rose',
                            ],
                            'phones' => [
                                'km_sub' => 'ទូរស័ព្ទទំនើប និងគ្រឿងបន្លាស់សុទ្ធ',
                                'en_sub' => 'Smartphones, cases & fast chargers',
                                'color' => 'blue',
                            ],
                            'computers' => [
                                'km_sub' => 'កុំព្យូទ័រយួរដៃ និងឧបករណ៍ការិយាល័យ',
                                'en_sub' => 'Laptops, monitors & workspace gear',
                                'color' => 'teal',
                            ],
                            'fashion' => [
                                'km_sub' => 'សម្លៀកបំពាក់ទាន់សម័យ និងកាបូបស្អាតៗ',
                                'en_sub' => 'Apparel, everyday bags & accessories',
                                'color' => 'amber',
                            ],
                            'beauty' => [
                                'km_sub' => 'ផលិតផលថែរក្សាស្បែក និងសម្រស់សុទ្ធ',
                                'en_sub' => 'Skincare essentials & beauty care',
                                'color' => 'purple',
                            ],
                        ];
                        $megaCounts = [];
                        $megaFeatured = [];
                        $megaTotalProducts = 0;
                        try {
                            $activeProductsQuery = \App\Models\Product::query()->where('is_active', true);
                            $megaCounts = (clone $activeProductsQuery)
                                ->selectRaw('category, COUNT(*) as total')
                                ->groupBy('category')
                                ->pluck('total', 'category')
                                ->all();
                            $megaTotalProducts = array_sum($megaCounts);
                            $megaFeatured = (clone $activeProductsQuery)
                                ->orderByDesc('is_new')
                                ->orderBy('sort_order')
                                ->get()
                                ->groupBy('category')
                                ->map(fn ($items) => $items->first())
                                ->all();
                        } catch (\Throwable $e) {
                            $megaCounts = [];
                            $megaFeatured = [];
                        }
                    @endphp
                    <div class="nav-mega-menu" id="navMegaMenu" style="display: none;">
                        <div class="mega-menu-topbar">
                            <div class="mega-search-wrap">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                <input type="text" id="megaCategorySearch" placeholder="{{ $locale === 'km' ? 'ស្វែងរកប្រភេទទំនិញ...' : 'Filter categories...' }}" oninput="filterMegaCategories(this.value)" autocomplete="off">
                            </div>
                            <div class="mega-quick-pills">
                                <a href="{{ route('store.deals') }}" class="mega-quick-pill deal">{{ $locale === 'km' ? 'ប្រូម៉ូសិន -30%' : 'Deals -30%' }}</a>
                                <a href="{{ route('store.new-arrivals') }}" class="mega-quick-pill new">{{ $locale === 'km' ? 'ទំនិញថ្មី' : 'New' }}</a>
                            </div>
                        </div>

                        <div class="mega-menu-grid">
                            <div class="mega-menu-categories" id="megaCategoryList" onmouseleave="resetMegaPreview()">
                                @foreach(config('store.categories') as $cat)
                                    @php
                                        $meta = $megaCategoryMeta[$cat] ?? ['km_sub' => '', 'en_sub' => '', 'color' => 'emerald'];
                                        $catLabel = $translations['categories'][$cat] ?? ucfirst($cat);
                                        $catSub = $locale === 'km' ? $meta['km_sub'] : $meta['en_sub'];
                                        $catCount = $megaCounts[$cat] ?? 0;
                                        $catUrl = route('store.products', ['category' => $cat]);
                                        $feat = $megaFeatured[$cat] ?? null;
                                        $featName = $feat ? ($locale === 'km' ? ($feat->name_km ?: $feat->name_en) : ($feat->name_en ?: $feat->name_km)) : '';
                                        $featImg = $feat ? ($feat->image_url ?? '') : '';
                                        $featPrice = $feat ? number_format((float) $feat->price, 2) : '';
                                    @endphp
                                    <a
                                        href="{{ $catUrl }}"
                                        class="mega-cat-item"
                                        data-cat-search="{{ strtolower($cat . ' ' . $catLabel . ' ' . $catSub) }}"
                                        data-title="{{ $catLabel }}"
                                        data-sub="{{ $catSub }}"
                                        data-count="{{ $catCount }}"
                                        data-url="{{ $catUrl }}"
                                        data-feat-name="{{ $featName }}"
                                        data-feat-img="{{ $featImg }}"
                                        data-feat-price="{{ $featPrice }}"
                                        onmouseenter="previewMegaCategory(this)"
                                        onfocus="previewMegaCategory(this)"
                                    >
                                        <div class="mega-cat-info">
                                            <div class="mega-cat-title-row">
                                                <strong>{{ $catLabel }}</strong>
                                                @if($catCount > 0)
                                                    <span class="mega-cat-count">{{ $catCount }}</span>
                                                @endif
                                            </div>
                                            @if($catSub)
                                                <small>{{ $catSub }}</small>
                                            @endif
                                        </div>
                                        <span class="mega-cat-arrow">›</span>
                                    </a>
                                @endforeach
                                <a href="{{ route('store.products') }}" class="mega-cat-item mega-cat-all" data-cat-search="all ទាំងអស់">
                                    <div class="mega-cat-info">
                                        <div class="mega-cat-title-row">
                                            <strong>{{ $locale === 'km' ? 'ទំនិញទាំងអស់' : 'All Products' }}</strong>
                                            @if($megaTotalProducts > 0)
                                                <span class="mega-cat-count">{{ $megaTotalProducts }}</span>
                                            @endif
                                        </div>
                                        <small>{{ $locale === 'km' ? 'មើលផលិតផលសរុបទាំងអស់ក្នុងហាង' : 'Browse complete catalog' }}</small>
                                    </div>
                                    <span class="mega-cat-arrow">›</span>
                                </a>
                            </div>

                            <div class="mega-menu-promo-card" id="megaPromoPreview"
                                data-default-badge="HOT DEAL"
                                data-default-title="Collection Trend"
                                data-default-desc="{{ $locale === 'km' ? 'បញ្ចុះតម្លៃរហូតដល់ 35% លើផលិតផលថ្មីៗប្រចាំសប្តាហ៍!' : 'Up to 35% discount on trending new arrivals!' }}"
                                data-default-url="{{ route('store.products') }}"
                                data-default-cta="{{ $locale === 'km' ? 'ទស្សនាទាំងអស់' : 'Explore All' }}"
                            >
                                <div>
                                    <span class="mega-promo-badge" id="megaPreviewBadge">HOT DEAL</span>
                                    <h4 id="megaPreviewTitle">Collection Trend</h4>
                                    <p id="megaPreviewDesc">{{ $locale === 'km' ? 'បញ្ចុះតម្លៃរហូតដល់ 35% លើផលិតផលថ្មីៗប្រចាំសប្តាហ៍!' : 'Up to 35% discount on trending new arrivals!' }}</p>
                                </div>

                                <div class="mega-preview-product" id="megaPreviewProduct" style="display: none;">
                                    <img id="megaPreviewImg" src="" alt="" loading="lazy">
                                    <div class="mega-preview-product-meta">
                                        <strong id="megaPreviewProdName"></strong>
                                        <span id="megaPreviewProdPrice"></span>
                                    </div>
                                </div>

                                <a href="{{ route('store.products') }}" class="mega-promo-btn" id="megaPreviewBtn">
                                    <span id="megaPreviewCta">{{ $locale === 'km' ? 'ទស្សនាទាំងអស់' : 'Explore All' }}</span>
                                    <span>→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nav Links Track -->
                <div class="nav-links-track">
                    <a href="{{ route('store.home') }}" class="nav-link-pill {{ request()->routeIs('store.home') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['home'] ?? ($locale === 'km' ? 'ទំព័រដើម' : 'Home') }}</span>
                    </a>
                    <a href="{{ route('store.products') }}" class="nav-link-pill {{ request()->routeIs('store.products') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['products'] ?? ($locale === 'km' ? 'ផលិតផល' : 'Products') }}</span>
                    </a>
                    <a href="{{ route('store.categories') }}" class="nav-link-pill {{ request()->routeIs('store.categories') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['categories'] ?? ($locale === 'km' ? 'ប្រភេទទំនិញ' : 'Categories') }}</span>
                    </a>
                    <a href="{{ route('store.new-arrivals') }}" class="nav-link-pill {{ request()->routeIs('store.new-arrivals') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['new'] ?? ($locale === 'km' ? 'ទំនិញថ្មី' : 'New Arrivals') }}</span>
                        <span class="nav-micro-badge badge-new">NEW</span>
                    </a>
                    <a href="{{ route('store.deals') }}" class="nav-link-pill nav-deal-pill {{ request()->routeIs('store.deals') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['deals'] ?? ($locale === 'km' ? 'ប្រូម៉ូសិនពិសេស' : 'Special Deals') }}</span>
                        <span class="nav-micro-badge badge-discount">-30%</span>
                    </a>
                    <a href="{{ route('store.services') }}" class="nav-link-pill {{ request()->routeIs('store.services') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['guarantee'] ?? ($locale === 'km' ? 'ការធានា&សេវា' : 'Warranty & Services') }}</span>
                    </a>
                    <a href="{{ route('store.about') }}" class="nav-link-pill {{ request()->routeIs('store.about') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['about'] ?? ($locale === 'km' ? 'អំពីយើង' : 'About Us') }}</span>
                    </a>
                    <a href="{{ route('store.contact') }}" class="nav-link-pill {{ request()->routeIs('store.contact') ? 'active' : '' }}">
                        <span>{{ $translations['nav']['contact'] ?? ($locale === 'km' ? 'ទាក់ទង' : 'Contact Us') }}</span>
                    </a>
                </div>

                <!-- Right Utility: Open Hours Status -->
                <div class="nav-right-utility">
                    <div class="nav-status-chip" title="{{ $storeSettings['business_hours'] ?? '8:00 AM - 9:00 PM' }}">
                        <span class="status-pulse-dot"></span>
                        <div class="status-chip-text">
                            <span class="status-open-label">{{ $locale === 'km' ? 'កំពុងបើកដំណើរការ' : 'Open Now' }}</span>
                            <span class="status-hours-time">{{ $locale === 'km' ? 'ម៉ោងធ្វើការ 8:00 ព្រឹក - 9:00 យប់' : '8:00 AM - 9:00 PM' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer" id="footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a class="brand footer-brand" href="{{ route('store.home') }}">
                    <span class="brand-mark footer-brand-emblem" aria-hidden="true">
                        <svg viewBox="0 0 36 36" width="38" height="38" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.5 14V11.5C12.5 8.46243 14.9624 6 18 6C21.0376 6 23.5 8.46243 23.5 11.5V14" stroke="#E2C482" stroke-width="2" stroke-linecap="round"/>
                            <path d="M9.5 14H26.5L25.3 26.5C25.1 28.2 23.7 29.5 22 29.5H14C12.3 29.5 10.9 28.2 10.7 26.5L9.5 14Z" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M14.5 19.5L17.2 22.2L22 17.4" stroke="#E2C482" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="brand-copy"><span class="brand-title-line">Collection<span>Trend</span></span><small class="footer-tagline-text">{{ $translations['footer']['tagline'] }}</small></span>
                </a>
                <p>{{ $translations['footer']['about'] }}</p>
                <div class="social-links" aria-label="{{ $translations['footer']['social'] }}">
                    <a href="#footer" aria-label="Facebook" class="social-btn facebook" title="Facebook">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03.26-1.5 1.5-1.5h2V2.14A26 26 0 0 0 14.5 2C11.77 2 10 3.65 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="#footer" aria-label="Telegram" class="social-btn telegram" title="Telegram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 0 0-.05-.18c-.06-.05-.14-.03-.21-.02-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.52 2.77-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .37z"/></svg>
                    </a>
                    <a href="#footer" aria-label="Instagram" class="social-btn instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="#footer" aria-label="TikTok" class="social-btn tiktok" title="TikTok">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.89 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.35 0 .68.06.99.16V9.45a6.37 6.37 0 0 0-.99-.08A6.34 6.34 0 0 0 3 15.67 6.34 6.34 0 0 0 9.34 22a6.34 6.34 0 0 0 6.34-6.33V9.26c1.28.91 2.83 1.45 4.51 1.48V7.29a4.88 4.88 0 0 1-.6-.6z"/></svg>
                    </a>
                </div>
            </div>
            <div class="footer-column footer-service-col">
                <h2>{{ $translations['footer']['customer_service'] }}</h2>
                <ul class="footer-links-list">
                    <li><a href="{{ route('store.services') }}#order-guide"><span>{{ $translations['footer']['how_to_order'] }}</span> <svg class="footer-link-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
                    <li><a href="{{ route('store.services') }}#shipping"><span>{{ $translations['footer']['shipping'] }}</span> <svg class="footer-link-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
                    <li><a href="{{ route('store.services') }}#returns"><span>{{ $translations['footer']['returns'] }}</span> <svg class="footer-link-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
                    <li><a href="{{ route('store.services') }}#faq"><span>{{ $translations['footer']['faq'] }}</span> <svg class="footer-link-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a></li>
                </ul>
            </div>
            <div class="footer-column footer-contact-col">
                <h2>{{ $translations['footer']['contact'] }}</h2>
                <div class="footer-contact-list">
                    <a class="contact-link" href="tel:{{ preg_replace('/[^0-9+]/', '', $storeSettings['contact_phone'] ?? '+855714504547') }}">
                        <span class="contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </span>
                        <div class="contact-details">
                            <span class="contact-label">{{ $locale === 'km' ? 'ទូរស័ព្ទដៃ' : 'Phone' }}</span>
                            <span class="contact-value">{{ $storeSettings['contact_phone'] ?? '+855 71 450 4547' }}</span>
                        </div>
                    </a>
                    <a class="contact-link" href="mailto:{{ $storeSettings['contact_email'] ?? 'hello@daramarket.com' }}">
                        <span class="contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <div class="contact-details">
                            <span class="contact-label">{{ $locale === 'km' ? 'អ៊ីមែល' : 'Email' }}</span>
                            <span class="contact-value">{{ $storeSettings['contact_email'] ?? 'hello@daramarket.com' }}</span>
                        </div>
                    </a>
                    <div class="contact-link contact-info-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </span>
                        <div class="contact-details">
                            <span class="contact-label">{{ $locale === 'km' ? 'ទីតាំង' : 'Location' }}</span>
                            <span class="contact-value">{{ $storeSettings['store_address'] ?? ($translations['footer']['location'] ?? 'ភ្នំពេញ កម្ពុជា') }}</span>
                        </div>
                    </div>
                    <div class="contact-link contact-info-item">
                        <span class="contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </span>
                        <div class="contact-details">
                            <span class="contact-label">{{ $locale === 'km' ? 'ម៉ោងធ្វើការ' : 'Hours' }}</span>
                            @php
                                $rawHours = $storeSettings['business_hours'] ?? '';
                                $displayHours = ($locale === 'en' && preg_match('/[\x{1780}-\x{17FF}]/u', $rawHours))
                                    ? ($translations['footer']['hours'] ?? 'Mon – Sun · 7:00 AM – 9:00 PM')
                                    : ($rawHours ?: ($translations['footer']['hours'] ?? 'Mon – Sun · 7:00 AM – 9:00 PM'));
                            @endphp
                            <span class="contact-value">{{ $displayHours }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-newsletter">
                <div class="newsletter-kicker-wrap">
                    <span class="footer-kicker">
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7-6.3-4.6-6.3 4.6 2.3-7-6-4.6h7.6z"/></svg>
                        {{ $translations['products']['newsletter_kicker'] }}
                    </span>
                </div>
                <h2>
                    @if ($locale === 'en')
                        Get the latest <span class="footer-italic-accent">updates</span>
                    @else
                        {{ $translations['footer']['newsletter'] }}
                    @endif
                </h2>
                <p>{{ $translations['footer']['newsletter_description'] }}</p>
                <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <label class="sr-only" for="newsletter-email">{{ $translations['footer']['email_label'] }}</label>
                    <div class="newsletter-input-group">
                        <span class="newsletter-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <input id="newsletter-email" name="email" type="email" placeholder="{{ $translations['footer']['email_placeholder'] }}" autocomplete="email" maxlength="255" required>
                        <button type="submit" aria-label="{{ $translations['footer']['subscribe'] }}">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        </button>
                    </div>
                </form>
                <span class="newsletter-message" role="status" aria-live="polite"></span>
                <div class="newsletter-trust-tags">
                    <span>
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        {{ $locale === 'km' ? 'សុវត្ថិភាព 100%' : '100% Safe' }}
                    </span>
                    <span>
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        {{ $locale === 'km' ? 'គ្មានសាររំខាន' : 'No Spam' }}
                    </span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <div class="footer-copy-text">
                    <span>© {{ date('Y') }} Collection Trend. {{ $translations['footer']['copyright'] }}</span>
                    <span class="footer-dot-divider">•</span>
                    <span class="footer-tagline-muted">{{ $translations['footer']['tagline'] }}</span>
                </div>
                <div class="footer-payment-badges" aria-label="{{ $locale === 'km' ? 'វិធីសាស្ត្រទូទាត់ប្រាក់' : 'Payment Methods' }}">
                    <span class="pay-badge" title="Bakong KHQR">
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        KHQR
                    </span>
                    <span class="pay-badge" title="Visa">VISA</span>
                    <span class="pay-badge" title="Mastercard">MasterCard</span>
                    <span class="pay-badge" title="Cash on Delivery">
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                        COD
                    </span>
                </div>
            </div>
        </div>
        <style>
            .site-footer {
                font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif !important;
            }
            .site-footer .footer-column h2,
            .site-footer .footer-newsletter h2 {
                font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif !important;
                font-weight: 800 !important;
                letter-spacing: -0.02em !important;
            }
            .site-footer .footer-italic-accent {
                font-family: 'Playfair Display', Georgia, serif !important;
                font-style: italic !important;
                font-weight: 700 !important;
                color: #e5b35a !important;
            }
            .site-footer .footer-payment-badges {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
            }
            .site-footer .footer-payment-badges .pay-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 13px !important;
                border-radius: 999px !important;
                background: rgba(255, 255, 255, 0.05) !important;
                border: 1px solid rgba(229, 179, 90, 0.22) !important;
                color: rgba(255, 255, 255, 0.9) !important;
                font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif !important;
                font-size: 0.72rem !important;
                font-weight: 700 !important;
                letter-spacing: 0.06em !important;
                transition: border-color 0.2s ease, background 0.2s ease, transform 0.2s ease !important;
            }
            .site-footer .footer-payment-badges .pay-badge:hover {
                background: rgba(229, 179, 90, 0.14) !important;
                border-color: rgba(229, 179, 90, 0.55) !important;
                color: #ffffff !important;
                transform: translateY(-1px);
            }
            .site-footer .footer-payment-badges .pay-badge svg {
                color: #e5b35a !important;
            }
        </style>
    </footer>

    <div class="toast-message" role="status" aria-live="polite"></div>

    <!-- Track Order Interactive Modal -->
    <div id="trackOrderModal" class="store-modal-backdrop" style="display: none;" onclick="if(event.target === this) closeTrackOrderModal()">
        <div class="store-modal-card">
            <div class="store-modal-header">
                <h3 style="display: inline-flex; align-items: center; gap: 8px;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    <span>{{ $locale === 'km' ? 'តាមដានស្ថានភាពការកុម្ម៉ង់' : 'Track Your Order' }}</span>
                </h3>
                <button type="button" class="store-modal-close" onclick="closeTrackOrderModal()">✕</button>
            </div>
            <div class="store-modal-body">
                <form id="trackOrderForm" onsubmit="handleTrackOrder(event)">
                    <div class="track-input-group">
                        <label for="track_order_number">{{ $locale === 'km' ? 'លេខសម្គាល់ការកុម្ម៉ង់ (Order Number)' : 'Order Number' }}</label>
                        <input id="track_order_number" type="text" placeholder="e.g. ORD-2026-6208 ឬ 6208" required autocomplete="off">
                    </div>
                    <div class="track-input-group">
                        <label for="track_phone">{{ $locale === 'km' ? 'លេខទូរស័ព្ទ (ស្រេចចិត្ត)' : 'Phone Number (Optional)' }}</label>
                        <input id="track_phone" type="tel" placeholder="e.g. 071 450 4547" autocomplete="off">
                    </div>
                    <button type="submit" id="trackSubmitBtn" class="track-submit-btn">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <span>{{ $locale === 'km' ? 'ពិនិត្យមើលស្ថានភាព' : 'Check Order Status' }}</span>
                    </button>
                </form>

                <div id="trackResultContainer" style="display: none;"></div>
            </div>
        </div>
    </div>

    @guest
    <!-- Login Interactive Modal -->
    <div id="loginModal" class="store-modal-backdrop login-modal-backdrop" style="display: none;" onclick="if(event.target === this) closeLoginModal()">
        <div class="store-modal-card login-modal-card">
            <div class="store-modal-header login-modal-header">
                <div class="login-modal-title-wrap">
                    <span class="login-modal-badge-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <div>
                        <h3>{{ $translations['account']['login_title'] ?? ($locale === 'km' ? 'ចូលគណនីរបស់អ្នក' : 'Sign in to your account') }}</h3>
                        <p class="login-modal-sub">{{ $locale === 'km' ? 'ស្វាគមន៍ការត្រឡប់មកវិញ • Collection Trend' : 'Welcome back • Collection Trend' }}</p>
                    </div>
                </div>
                <button type="button" class="store-modal-close" onclick="closeLoginModal()" aria-label="Close">✕</button>
            </div>
            <div class="store-modal-body login-modal-body">
                <a class="login-modal-google-btn" href="{{ route('google.redirect') }}">
                    <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true" style="flex-shrink: 0;"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
                    <span>{{ $translations['account']['google_continue'] ?? ($locale === 'km' ? 'បន្តជាមួយ Google' : 'Continue with Google') }}</span>
                </a>

                <div class="login-modal-divider">
                    <span>{{ $translations['account']['or_email'] ?? ($locale === 'km' ? 'ឬបន្តដោយប្រើអ៊ីមែល' : 'or continue with email') }}</span>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="track-input-group login-field">
                        <label for="modal_login_email">{{ $translations['account']['email'] ?? ($locale === 'km' ? 'អាសយដ្ឋានអ៊ីមែល' : 'Email address') }} <span style="color:#ef4444;">*</span></label>
                        <div class="login-modal-input-wrap">
                            <span class="login-modal-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </span>
                            <input id="modal_login_email" name="email" type="email" autocomplete="email" placeholder="{{ $translations['account']['email_placeholder'] ?? 'example@gmail.com' }}" required>
                        </div>
                    </div>

                    <div class="track-input-group login-field">
                        <label for="modal_login_password">{{ $translations['account']['password'] ?? ($locale === 'km' ? 'ពាក្យសម្ងាត់' : 'Password') }} <span style="color:#ef4444;">*</span></label>
                        <div class="login-modal-input-wrap">
                            <span class="login-modal-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input id="modal_login_password" name="password" type="password" autocomplete="current-password" placeholder="{{ $translations['account']['password_placeholder'] ?? '••••••••' }}" required style="padding-right: 40px;">
                            <button type="button" class="login-modal-pwd-toggle" onclick="toggleModalPassword('modal_login_password', this)" aria-label="Toggle password" tabindex="-1">
                                <svg class="eye-open" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <svg class="eye-closed" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                            </button>
                        </div>
                    </div>

                    <div class="login-modal-remember">
                        <label for="modal_remember">
                            <input id="modal_remember" name="remember" type="checkbox" value="1">
                            <span>{{ $translations['account']['remember'] ?? ($locale === 'km' ? 'ចងចាំខ្ញុំ' : 'Remember me') }}</span>
                        </label>
                    </div>

                    <button type="submit" class="login-modal-submit-btn">
                        <span>{{ $translations['account']['login'] ?? ($locale === 'km' ? 'ចូលគណនី' : 'Sign in') }}</span>
                        <span class="login-modal-arrow">→</span>
                    </button>
                </form>

                <p class="login-modal-switch">
                    {{ $translations['account']['no_account'] ?? ($locale === 'km' ? 'មិនទាន់មានគណនីមែនទេ?' : "Don't have an account?") }}
                    <a href="{{ route('register') }}">{{ $translations['account']['register_link'] ?? ($locale === 'km' ? 'បង្កើតគណនី' : 'Create one') }} →</a>
                </p>
            </div>
        </div>
    </div>
    @endguest

    <style>
    /* Modern Track Order Modal Enhancements */
    .store-modal-card {
        max-height: 92vh;
        display: flex;
        flex-direction: column;
    }
    .store-modal-body {
        overflow-y: auto;
        max-height: calc(92vh - 65px);
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .login-modal-backdrop {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        background: rgba(10, 29, 21, 0.62);
    }
    .login-modal-card {
        max-width: 440px;
        border-radius: 22px;
        box-shadow: 0 28px 70px -12px rgba(9, 32, 23, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.14);
    }
    .login-modal-header {
        padding: 20px 24px;
        background: radial-gradient(circle at 90% 10%, rgba(216, 169, 98, 0.22) 0%, transparent 55%),
                    linear-gradient(135deg, #10291f 0%, #173e2c 55%, #20523d 100%);
        border-bottom: 1.5px solid rgba(216, 169, 98, 0.35);
    }
    .login-modal-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .login-modal-badge-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: rgba(216, 169, 98, 0.18);
        border: 1px solid rgba(216, 169, 98, 0.4);
        color: #f4d79e;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }
    .login-modal-header h3 {
        font-size: 16.5px;
        margin: 0;
        line-height: 1.25;
    }
    .login-modal-sub {
        margin: 3px 0 0;
        font-size: 11.5px;
        color: rgba(226, 237, 224, 0.78);
        font-weight: 500;
    }
    .login-modal-body {
        padding: 24px 26px 26px;
    }
    .login-modal-google-btn {
        width: 100%;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border-radius: 12px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        color: #1e293b;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .login-modal-google-btn:hover {
        border-color: #4285f4;
        color: #1a56db;
        background: #f8faff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(66, 133, 244, 0.14);
    }
    .login-modal-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 18px 0 16px;
        color: #94a3b8;
        font-size: 11.5px;
        font-weight: 600;
    }
    .login-modal-divider::before,
    .login-modal-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }
    .login-field {
        margin-bottom: 14px;
    }
    .login-modal-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .login-modal-input-wrap input {
        width: 100%;
        height: 46px;
        padding-left: 40px !important;
        border-radius: 12px;
        border: 1.5px solid #dde6df;
        background: #f8faf9;
        font-size: 13.5px;
        transition: all 0.2s ease;
    }
    .login-modal-input-wrap input:focus {
        background: #ffffff;
        border-color: #173e2c;
        box-shadow: 0 0 0 3.5px rgba(36, 89, 67, 0.12);
    }
    .login-modal-input-wrap:focus-within .login-modal-icon {
        color: #173e2c;
    }
    .login-modal-icon {
        position: absolute;
        left: 13px;
        color: #7b8d81;
        display: flex;
        align-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }
    .login-modal-pwd-toggle {
        position: absolute;
        right: 11px;
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
        transition: color 0.15s ease;
    }
    .login-modal-pwd-toggle:hover {
        color: #173e2c;
    }
    .login-modal-remember {
        margin: 2px 0 18px;
        font-size: 12.5px;
        color: #475569;
    }
    .login-modal-remember label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-weight: 500;
    }
    .login-modal-remember input[type="checkbox"] {
        accent-color: #173e2c;
        width: 15px;
        height: 15px;
    }
    .login-modal-submit-btn {
        width: 100%;
        height: 46px;
        border-radius: 12px;
        border: 1px solid rgba(216, 169, 98, 0.35);
        background: linear-gradient(135deg, #10291f 0%, #173e2c 55%, #245943 100%);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 20px -4px rgba(16, 41, 31, 0.35);
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .login-modal-submit-btn:hover {
        transform: translateY(-1.5px);
        box-shadow: 0 12px 26px -4px rgba(16, 41, 31, 0.45);
        border-color: rgba(216, 169, 98, 0.65);
    }
    .login-modal-arrow {
        transition: transform 0.2s ease;
    }
    .login-modal-submit-btn:hover .login-modal-arrow {
        transform: translateX(3px);
    }
    .login-modal-switch {
        margin: 18px 0 0;
        padding-top: 16px;
        border-top: 1px solid #eef2ef;
        text-align: center;
        font-size: 12.5px;
        color: #64748b;
    }
    .login-modal-switch a {
        color: #173e2c;
        font-weight: 700;
        text-decoration: none;
        margin-left: 4px;
    }
    .login-modal-switch a:hover {
        text-decoration: underline;
    }
    .track-result-box {
        margin-top: 18px;
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    }
    .track-timeline-wrapper {
        position: relative;
        margin: 22px 0 16px;
        padding: 0 4px;
    }
    .track-timeline-wrapper::before {
        content: "";
        position: absolute;
        top: 15px;
        left: 24px;
        right: 24px;
        height: 4px;
        background: #e2e8f0;
        border-radius: 999px;
        z-index: 1;
    }
    .track-timeline-bar {
        position: absolute;
        top: 15px;
        left: 24px;
        max-width: calc(100% - 48px);
        height: 4px;
        background: linear-gradient(90deg, #16a34a, #22c55e);
        border-radius: 999px;
        z-index: 2;
        transition: width 0.4s ease;
    }
    .track-timeline {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 3;
    }
    .timeline-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        flex: 1;
        text-align: center;
    }
    .timeline-step .step-node {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #ffffff;
        border: 2.5px solid #cbd5e1;
        color: #64748b;
        font-weight: 800;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.06);
    }
    .timeline-step.is-done .step-node {
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
    .timeline-step.is-current .step-node {
        background: #f59e0b;
        border-color: #f59e0b;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.25);
        animation: pulseStepNode 1.8s infinite;
    }
    @keyframes pulseStepNode {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); }
        70% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
    .timeline-step .step-title {
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
        line-height: 1.2;
    }
    .timeline-step .step-sub {
        font-size: 9.5px;
        color: #94a3b8;
    }
    .timeline-step.is-done .step-title,
    .timeline-step.is-current .step-title {
        color: #0f172a;
    }
    .track-cancelled-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 14px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 16px 0;
    }
    .cancelled-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #ef4444;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .track-status-note {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 12px 14px;
        margin: 16px 0;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .note-icon {
        font-size: 18px;
        line-height: 1.2;
    }
    .note-km {
        margin: 0;
        font-size: 12.5px;
        font-weight: 700;
        color: #166534;
        line-height: 1.4;
    }
    .note-en {
        margin: 3px 0 0;
        font-size: 11px;
        color: #15803d;
        opacity: 0.85;
    }
    .track-items-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 14px;
    }
    .track-items-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        padding-bottom: 8px;
        border-bottom: 1px dashed #e2e8f0;
        margin-bottom: 8px;
    }
    .track-item-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
    }
    .track-item-row:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }
    .track-item-img {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .track-item-details {
        flex: 1;
        min-width: 0;
    }
    .track-item-name {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .track-item-meta {
        font-size: 11px;
        color: #64748b;
    }
    .track-item-price {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .track-info-summary {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        font-size: 12px;
    }
    .summary-col {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
    }
    .summary-lbl {
        color: #64748b;
        font-weight: 600;
        flex-shrink: 0;
    }
    .summary-val {
        color: #1e293b;
        text-align: right;
        font-weight: 500;
    }
    .total-col {
        border-top: 1px dashed #e2e8f0;
        padding-top: 8px;
        margin-top: 2px;
    }
    .summary-val-total {
        font-size: 16px;
        font-weight: 800;
        color: #16a34a;
    }
    .track-action-bar {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }
    .btn-track-refresh {
        flex: 1;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s ease;
    }
    .btn-track-refresh:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .btn-track-call {
        flex: 1;
        background: #173e2c;
        color: #ffffff;
        border: none;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background 0.15s ease;
    }
    .btn-track-call:hover {
        background: #245943;
        color: #ffffff;
    }
    .status-tag-pending { background: #fef3c7; color: #b45309; }
    .status-tag-processing { background: #dbeafe; color: #1d4ed8; }
    .status-tag-shipped { background: #ede9fe; color: #6d28d9; }
    .status-tag-delivered { background: #dcfce7; color: #15803d; }
    .status-tag-cancelled { background: #fee2e2; color: #b91c1c; }
    .track-error-box {
        margin-top: 16px;
        padding: 14px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    </style>

    <!-- Announcement & Modal Scripts -->
    <script>
    // 1. Rotating Announcement Ticker
    let currentTickerIdx = 0;
    const tickerItems = document.querySelectorAll('.ticker-item');
    let tickerInterval = null;

    function showTickerItem(idx) {
        if (!tickerItems.length) return;
        tickerItems.forEach(el => el.classList.remove('is-active'));
        currentTickerIdx = (idx + tickerItems.length) % tickerItems.length;
        tickerItems[currentTickerIdx].classList.add('is-active');
    }

    function nextTickerItem() {
        showTickerItem(currentTickerIdx + 1);
    }

    function prevTickerItem() {
        showTickerItem(currentTickerIdx - 1);
    }

    function startTickerTimer() {
        if (tickerInterval) clearInterval(tickerInterval);
        tickerInterval = setInterval(nextTickerItem, 4000);
    }

    const tickerEl = document.getElementById('announcementTicker');
    if (tickerEl) {
        tickerEl.addEventListener('mouseenter', () => clearInterval(tickerInterval));
        tickerEl.addEventListener('mouseleave', startTickerTimer);
        startTickerTimer();
    }

    // 2. Flash Sale Countdown Timer
    function startFlashCountdown() {
        if (!document.getElementById('tbHours')) return;
        let totalSeconds = (5 * 3600) + (28 * 60) + 42;
        const hrsEl = document.getElementById('tbHours');
        const minEl = document.getElementById('tbMins');
        const secEl = document.getElementById('tbSecs');

        setInterval(() => {
            if (totalSeconds > 0) {
                totalSeconds--;
                const hrs = Math.floor(totalSeconds / 3600);
                const mins = Math.floor((totalSeconds % 3600) / 60);
                const secs = totalSeconds % 60;
                if (hrsEl) hrsEl.textContent = String(hrs).padStart(2, '0');
                if (minEl) minEl.textContent = String(mins).padStart(2, '0');
                if (secEl) secEl.textContent = String(secs).padStart(2, '0');
            }
        }, 1000);
    }
    startFlashCountdown();

    // 3. One-Click Copy Coupon Code
    function copyPromoCode(code, btn) {
        navigator.clipboard.writeText(code).then(() => {
            const hint = btn.querySelector('.copy-hint');
            const orig = hint.textContent;
            hint.textContent = '✓ Copied!';
            hint.style.background = '#245943';
            hint.style.color = '#fff';
            setTimeout(() => {
                hint.textContent = orig;
                hint.style.background = '#d8a962';
                hint.style.color = '#10291f';
            }, 2000);
        });
    }

    // 4. Track Order Modal & AJAX
    function openTrackOrderModal() {
        const modal = document.getElementById('trackOrderModal');
        if (modal) {
            modal.style.display = 'flex';
            const input = document.getElementById('track_order_number');
            const phoneInput = document.getElementById('track_phone');
            if (input && !input.value.trim()) {
                const savedOrder = localStorage.getItem('dara_last_order');
                if (savedOrder) input.value = savedOrder;
            }
            if (phoneInput && !phoneInput.value.trim()) {
                const savedPhone = localStorage.getItem('dara_last_order_phone');
                if (savedPhone) phoneInput.value = savedPhone;
            }
            if (input) input.focus();
        }
    }

    function closeTrackOrderModal() {
        const modal = document.getElementById('trackOrderModal');
        if (modal) modal.style.display = 'none';
    }

    async function handleTrackOrder(e) {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        const orderNum = document.getElementById('track_order_number').value.trim();
        const phone = document.getElementById('track_phone').value.trim();
        const resBox = document.getElementById('trackResultContainer');
        const submitBtn = document.getElementById('trackSubmitBtn');

        if (!orderNum) return;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>⏳</span><span>កំពុងស្វែងរក... (Searching)</span>';

        try {
            const url = `{{ route('store.track-order') }}?order_number=${encodeURIComponent(orderNum)}&phone=${encodeURIComponent(phone)}`;
            const resp = await fetch(url);
            const data = await resp.json();

            if (data.success && data.order) {
                const ord = data.order;
                const status = (ord.status || 'pending').toLowerCase();
                const isCancelled = (status === 'cancelled');

                const statusIcons = {
                    pending: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
                    processing: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>',
                    shipped: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>',
                    delivered: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
                    cancelled: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>'
                };

                const statusLabels = {
                    'pending': { text: `${statusIcons.pending} <span>រង់ចាំការបញ្ជាក់</span>`, sub: 'Pending Confirmation', class: 'status-tag-pending' },
                    'processing': { text: `${statusIcons.processing} <span>កំពុងរៀបចំទំនិញ</span>`, sub: 'Processing & Packing', class: 'status-tag-processing' },
                    'shipped': { text: `${statusIcons.shipped} <span>កំពុងដឹកជញ្ជូន</span>`, sub: 'Out for Delivery', class: 'status-tag-shipped' },
                    'delivered': { text: `${statusIcons.delivered} <span>ដឹកជញ្ជូនជោគជ័យ</span>`, sub: 'Delivered', class: 'status-tag-delivered' },
                    'cancelled': { text: `${statusIcons.cancelled} <span>បានលុបចោល</span>`, sub: 'Cancelled', class: 'status-tag-cancelled' }
                };

                const currentStatusInfo = statusLabels[status] || statusLabels['pending'];

                // Fulfillment steps
                const steps = ['pending', 'processing', 'shipped', 'delivered'];
                const curIdx = steps.indexOf(status);

                // Progress line width
                let progressPercent = 0;
                if (curIdx === 0) progressPercent = 12;
                else if (curIdx === 1) progressPercent = 42;
                else if (curIdx === 2) progressPercent = 75;
                else if (curIdx === 3) progressPercent = 100;

                let timelineHtml = '';
                if (isCancelled) {
                    timelineHtml = `
                        <div class="track-cancelled-alert">
                            <div class="cancelled-icon">✕</div>
                            <div class="cancelled-content">
                                <strong style="color: #991b1b; font-size: 13.5px;">ការបញ្ជាទិញនេះត្រូវបានលុបចោល (Order Cancelled)</strong>
                                <p style="margin: 4px 0 0; font-size: 12px; color: #b91c1c;">${ord.status_note?.km || 'សូមទាក់ទងមកកាន់យើងខ្ញុំតាម 071 450 4547 ប្រសិនបើមានចម្ងល់។'}</p>
                            </div>
                        </div>
                    `;
                } else {
                    timelineHtml = `
                        <div class="track-timeline-wrapper">
                            <div class="track-timeline-bar" style="width: ${progressPercent}%;"></div>
                            <div class="track-timeline">
                                <div class="timeline-step ${curIdx >= 0 ? 'is-done' : ''} ${curIdx === 0 ? 'is-current' : ''}">
                                    <div class="step-node">${curIdx > 0 ? '✓' : '1'}</div>
                                    <span class="step-title">បានកុម្ម៉ង់</span>
                                    <small class="step-sub">Placed</small>
                                </div>
                                <div class="timeline-step ${curIdx >= 1 ? 'is-done' : ''} ${curIdx === 1 ? 'is-current' : ''}">
                                    <div class="step-node">${curIdx > 1 ? '✓' : '2'}</div>
                                    <span class="step-title">កំពុងរៀបចំ</span>
                                    <small class="step-sub">Processing</small>
                                </div>
                                <div class="timeline-step ${curIdx >= 2 ? 'is-done' : ''} ${curIdx === 2 ? 'is-current' : ''}">
                                    <div class="step-node">${curIdx > 2 ? '✓' : '3'}</div>
                                    <span class="step-title">កំពុងដឹក</span>
                                    <small class="step-sub">Shipped</small>
                                </div>
                                <div class="timeline-step ${curIdx >= 3 ? 'is-done' : ''} ${curIdx === 3 ? 'is-current' : ''}">
                                    <div class="step-node">${curIdx >= 3 ? '✓' : '4'}</div>
                                    <span class="step-title">បានដឹកដល់</span>
                                    <small class="step-sub">Delivered</small>
                                </div>
                            </div>
                        </div>
                    `;
                }

                // Render purchased items if available
                let itemsHtml = '';
                if (ord.items && ord.items.length > 0) {
                    itemsHtml = `
                        <div class="track-items-box">
                            <div class="track-items-title">
                                <span style="display: inline-flex; align-items: center; gap: 6px;">
                                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#245943" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                                    <span>ទំនិញក្នុងកញ្ចប់ (${ord.items.length} មុខ)</span>
                                </span>
                                <small style="color: #64748b;">${ord.date}</small>
                            </div>
                            <div class="track-items-list">
                                ${ord.items.map(it => `
                                    <div class="track-item-row">
                                        <img src="${it.image}" alt="${it.name}" class="track-item-img" onerror="this.src='https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&auto=format&fit=crop&q=80'">
                                        <div class="track-item-details">
                                            <div class="track-item-name">${it.name}</div>
                                            <div class="track-item-meta">ចំនួន: <strong>x${it.quantity}</strong> · $${it.price} / មួយ</div>
                                        </div>
                                        <div class="track-item-price">$${(it.quantity * parseFloat(it.price)).toFixed(2)}</div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                }

                // Payment method label
                const payMethodMap = {
                    'aba_pay': 'ABA PAY (KHQR)',
                    'bakong': 'Bakong KHQR',
                    'cod': 'Cash on Delivery (COD)'
                };
                const payMethodName = payMethodMap[ord.payment_method] || ord.payment_method || 'ABA PAY (KHQR)';
                const isPaid = (ord.payment_status === 'paid');

                resBox.innerHTML = `
                    <div class="track-result-box">
                        <div class="result-header">
                            <div>
                                <span class="result-order-num">#${ord.order_number}</span>
                                <small style="display:flex; align-items:center; gap:5px; flex-wrap:wrap; color:#64748b; font-size:11.5px; margin-top:2px;">
                                    <span>អតិថិជន: <strong>${ord.customer_name}</strong></span>
                                    <span>·</span>
                                    <span style="display:inline-flex; align-items:center; gap:3px;">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        <strong>${ord.customer_phone || ''}</strong>
                                    </span>
                                </small>
                            </div>
                            <div style="text-align: right;">
                                <span class="result-status-tag ${currentStatusInfo.class}" style="display:inline-flex; align-items:center; gap:5px;">${currentStatusInfo.text}</span>
                                <small style="display:block; font-size:10px; color:#64748b; margin-top:3px;">${currentStatusInfo.sub}</small>
                            </div>
                        </div>

                        ${timelineHtml}

                        <!-- Status Description Note -->
                        <div class="track-status-note">
                            <span class="note-icon" style="display:inline-flex; align-items:center; justify-content:center; color:#245943;">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            </span>
                            <div class="note-body">
                                <p class="note-km">${ord.status_note?.km || ''}</p>
                                <p class="note-en">${ord.status_note?.en || ''}</p>
                            </div>
                        </div>

                        ${itemsHtml}

                        <!-- Delivery and Payment Summary -->
                        <div class="track-info-summary">
                            <div class="summary-col">
                                <span class="summary-lbl" style="display:inline-flex; align-items:center; gap:5px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#245943" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    <span>អាសយដ្ឋានដឹកជញ្ជូន:</span>
                                </span>
                                <span class="summary-val">${ord.shipping_address || 'រាជធានីភ្នំពេញ'}</span>
                            </div>
                            <div class="summary-col">
                                <span class="summary-lbl" style="display:inline-flex; align-items:center; gap:5px;">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#245943" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                    <span>ការទូទាត់ប្រាក់:</span>
                                </span>
                                <span class="summary-val">
                                    ${payMethodName} · 
                                    <strong style="color: ${isPaid ? '#16a34a' : '#d97706'}; display:inline-flex; align-items:center; gap:4px;">
                                        ${isPaid ? `${statusIcons.delivered} <span>បានទូទាត់ (Paid)</span>` : `${statusIcons.pending} <span>រង់ចាំទូទាត់ (Pending)</span>`}
                                    </strong>
                                </span>
                            </div>
                            <div class="summary-col total-col">
                                <span class="summary-lbl">សរុបទឹកប្រាក់:</span>
                                <span class="summary-val-total">$${ord.total_amount}</span>
                            </div>
                        </div>

                        <!-- Live Action Bar -->
                        <div class="track-action-bar">
                            <button type="button" class="btn-track-refresh" onclick="handleTrackOrder(event)" title="ពិនិត្យស្ថានភាពចុងក្រោយ" style="display:inline-flex; align-items:center; justify-content:center; gap:6px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                                <span>ពិនិត្យឡើងវិញ (Refresh)</span>
                            </button>
                            <a href="tel:0714504547" class="btn-track-call" style="display:inline-flex; align-items:center; justify-content:center; gap:6px;">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                <span>Call Hotline: 071 450 4547</span>
                            </a>
                        </div>
                    </div>
                `;
                resBox.style.display = 'block';
            } else {
                resBox.innerHTML = `
                    <div class="track-error-box">
                        <span style="font-size: 20px;">⚠️</span>
                        <div>
                            <strong style="color: #991b1b; font-size: 13px;">រកមិនឃើញការកុម្ម៉ង់!</strong>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: #b91c1c;">
                                ${data.message || 'សូមពិនិត្យលេខកុម្ម៉ង់ (#ORD-xxxx) រួចព្យាយាមម្តងទៀត។'}
                            </p>
                        </div>
                    </div>
                `;
                resBox.style.display = 'block';
            }
        } catch (err) {
            console.error(err);
            resBox.innerHTML = `
                <div class="track-error-box">
                    <span style="font-size: 20px;">⚠️</span>
                    <div>
                        <strong style="color: #991b1b; font-size: 13px;">មានបញ្ហាក្នុងការស្វែងរក!</strong>
                        <p style="margin: 4px 0 0 0; font-size: 12px; color: #b91c1c;">
                            សូមពិនិត្យការតភ្ជាប់អ៊ីនធឺណិត ឬទាក់ទងមកកាន់ 071 450 4547។
                        </p>
                    </div>
                </div>
            `;
            resBox.style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>🔍</span><span>{{ $locale === 'km' ? 'ពិនិត្យមើលស្ថានភាព' : 'Check Order Status' }}</span>';
        }
    }

    // 5. Account Menu Dropdown
    function toggleAccountMenu() {
        const menu = document.getElementById('accountDropdownMenu');
        if (menu) {
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }
    }

    // 6. Mini-Cart Drawer Logic
    function getStoredCartData() {
        try {
            const raw = localStorage.getItem('dara-market-cart');
            if (raw) {
                const parsed = JSON.parse(raw);
                if (!parsed.items || !Array.isArray(parsed.items)) {
                    parsed.items = [];
                    if (parsed.count > 0 && parsed.total > 0) {
                        parsed.items.push({
                            id: 1,
                            name: 'Everyday backpack',
                            price: parsed.total / parsed.count,
                            image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&auto=format&fit=crop&q=80',
                            quantity: parsed.count
                        });
                    }
                }
                return parsed;
            }
        } catch (e) {
            console.error(e);
        }
        return { count: 0, total: 0, items: [] };
    }

    function saveCartData(cart) {
        localStorage.setItem('dara-market-cart', JSON.stringify(cart));
        document.querySelectorAll('.cart-count').forEach(el => el.textContent = String(cart.count));
        document.querySelectorAll('.cart-total').forEach(el => el.textContent = cart.total.toFixed(2));
    }

    function openMiniCart() {
        if (typeof openCartDrawer === 'function') {
            openCartDrawer();
        }
    }

    function closeMiniCart() {
        if (typeof closeCartDrawer === 'function') {
            closeCartDrawer();
        }
    }

    function renderMiniCart() {
        if (typeof renderCartDrawerItems === 'function' && typeof getStoredCart === 'function') {
            renderCartDrawerItems(getStoredCart());
        }
    }
    window.renderMiniCart = renderMiniCart;

    function clearFullCart() {
        if (!confirm('Are you sure you want to clear your cart?')) return;
        if (typeof saveStoredCart === 'function') {
            saveStoredCart({ count: 0, total: 0, items: [] });
        }
    }

    // 7. Live Instant Search Suggestions
    let searchDebounceTimer = null;

    function showSearchSuggest() {
        const box = document.getElementById('searchSuggestBox');
        if (box) box.style.display = 'block';
    }

    function clearSearchInput() {
        const input = document.getElementById('store-search');
        const clearBtn = document.getElementById('searchClearBtn');
        const liveRes = document.getElementById('searchLiveResults');
        if (input) { input.value = ''; input.focus(); }
        if (clearBtn) clearBtn.style.display = 'none';
        if (liveRes) liveRes.innerHTML = '';
    }

    function quickFillSearch(term) {
        const input = document.getElementById('store-search');
        if (input) {
            input.value = term;
            handleSearchInput(term);
        }
    }

    function handleSearchInput(query) {
        const clearBtn = document.getElementById('searchClearBtn');
        const liveRes = document.getElementById('searchLiveResults');
        const box = document.getElementById('searchSuggestBox');
        if (clearBtn) clearBtn.style.display = query.trim() ? 'grid' : 'none';
        if (box) box.style.display = 'block';

        if (searchDebounceTimer) clearTimeout(searchDebounceTimer);

        if (!query.trim()) {
            if (liveRes) liveRes.innerHTML = '';
            return;
        }

        searchDebounceTimer = setTimeout(async () => {
            const cat = document.getElementById('searchCategorySelect')?.value || 'all';
            try {
                const resp = await fetch(`{{ route('store.api.search') }}?q=${encodeURIComponent(query)}&category=${encodeURIComponent(cat)}`);
                const data = await resp.json();

                if (data.products && data.products.length > 0) {
                    liveRes.innerHTML = data.products.map(p => `
                        <a href="{{ route('store.products') }}?q=${encodeURIComponent(p.name_en)}" class="search-live-item">
                            <img src="${p.image_url}" alt="${p.name_en}" class="search-live-thumb" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'40\\' height=\\'40\\'><rect width=\\'40\\' height=\\'40\\' fill=\\'%23edf5ed\\'/><text x=\\'20\\' y=\\'25\\' font-size=\\'14\\' text-anchor=\\'middle\\'>🛍️</text></svg>'">
                            <div class="search-live-info">
                                <div class="search-live-title">${p.name_en}</div>
                                <div class="search-live-cat">${p.category}</div>
                            </div>
                            <span class="search-live-price">$${Number(p.price).toFixed(2)}</span>
                        </a>
                    `).join('');
                } else {
                    liveRes.innerHTML = `
                        <div style="padding:14px 16px; font-size:12px; color:#839487; text-align:center;">
                            No matching products found. Press Enter to view catalog.
                        </div>
                    `;
                }
            } catch (err) {
                console.error(err);
            }
        }, 220);
    }

    // 8. Navigation Category Mega Menu
    function toggleNavCategoryMenu() {
        const menu = document.getElementById('navMegaMenu');
        const btn = document.getElementById('navCategoryBtn');
        if (menu) {
            const isHidden = menu.style.display === 'none';
            menu.style.display = isHidden ? 'block' : 'none';
            if (btn) btn.classList.toggle('is-open', isHidden);
        }
    }

    // Global outside click handler to close dropdowns
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-box-wrapper')) {
            const suggestBox = document.getElementById('searchSuggestBox');
            if (suggestBox) suggestBox.style.display = 'none';
        }
        if (!e.target.closest('.account-dropdown-wrapper') && !e.target.closest('.account-pill-button') && !e.target.closest('.bottom-nav-account-trigger') && !e.target.closest('.mobile-account-sheet')) {
            const accMenu = document.getElementById('accountDropdownMenu');
            if (accMenu) accMenu.style.display = 'none';
        }
        if (!e.target.closest('.nav-category-dropdown-wrapper')) {
            const megaMenu = document.getElementById('navMegaMenu');
            const catBtn = document.getElementById('navCategoryBtn');
            if (megaMenu) megaMenu.style.display = 'none';
            if (catBtn) catBtn.classList.remove('is-open');
        }
    });

    @if(session('success'))
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('success')));
                }
            }, 300);
        });
    @elseif(session('error'))
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('error')));
                }
            }, 300);
        });
    @endif
    </script>
    <!-- Slide-Out Shopping Cart Drawer -->
    <div id="cartDrawerBackdrop" class="cart-drawer-backdrop" onclick="closeCartDrawer()" style="display: none;"></div>
    <aside id="cartDrawerPanel" class="cart-drawer-panel" style="display: none;" aria-label="Shopping Cart Drawer">
        <div class="cart-drawer-header">
            <div class="cart-drawer-title-box">
                <span class="drawer-header-icon">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </span>
                <h3>{{ $locale === 'km' ? 'កន្ត្រកទំនិញ' : 'Shopping Cart' }}</h3>
                <span class="drawer-count-badge" id="drawerCartCountBadge">0 មុខ</span>
            </div>
            <div class="cart-drawer-header-actions">
                <button type="button" class="btn-drawer-clear" id="drawerClearBtn" onclick="clearWholeCart()" style="display: none;" title="សម្អាតកន្ត្រកទាំងអស់">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    <span>{{ $locale === 'km' ? 'សម្អាត' : 'Clear' }}</span>
                </button>
                <button type="button" class="cart-drawer-close" onclick="closeCartDrawer()" aria-label="Close Cart">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Free Delivery Tracker -->
        <div class="drawer-free-shipping-bar" id="drawerShippingBar">
            <div class="drawer-fs-header">
                <span id="drawerFsText" style="display:inline-flex; align-items:center; gap:6px;">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <span>{{ $locale === 'km' ? 'ដឹកជញ្ជូនឥតគិតថ្លៃសម្រាប់ការកុម្ម៉ង់ចាប់ពី $35.00 ឡើងទៅ' : 'Free Delivery on orders ≥ $35.00' }}</span>
                </span>
                <span id="drawerFsPercentBadge" class="drawer-fs-badge">0%</span>
            </div>
            <div class="drawer-fs-track">
                <div class="drawer-fs-fill" id="drawerFsFill" style="width: 0%;"></div>
            </div>
        </div>

        <!-- Cart Items List Container -->
        <div class="cart-drawer-body" id="cartDrawerBody">
            <div id="cartDrawerItems" class="drawer-items-list">
                <!-- Injected via JavaScript -->
            </div>

            <!-- Enhanced Modern Empty State -->
            <div id="cartDrawerEmpty" class="drawer-empty-box" style="display: none;">
                <div class="drawer-empty-art">
                    <div class="empty-art-glow"></div>
                    <div class="empty-art-icon">
                        <svg viewBox="0 0 24 24" width="46" height="46" fill="none" stroke="#245943" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </div>
                </div>
                <h4>{{ $locale === 'km' ? 'កន្ត្រករបស់អ្នកកំពុងរង់ចាំ!' : 'Your cart is empty!' }}</h4>
                <p>{{ $locale === 'km' ? 'មិនទាន់មានទំនិញក្នុងកន្ត្រកនៅឡើយទេ។ សូមចាប់ផ្តើមស្វែងរកទំនិញពេញនិយម ឬទំនិញបញ្ចុះតម្លៃពិសេសថ្ងៃនេះ!' : 'Explore our catalog and find the best deals curated just for you.' }}</p>
                
                <!-- Quick Category Tags -->
                <div class="empty-quick-tags">
                    <a href="{{ route('store.products') }}?filter=sale" class="empty-cat-pill" onclick="closeCartDrawer()">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-1px; margin-right:3px;"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><circle cx="7" cy="7" r="1.5"></circle></svg>
                        <span>{{ $locale === 'km' ? 'បញ្ចុះតម្លៃ' : 'Hot Deals' }}</span>
                    </a>
                    <a href="{{ route('store.products') }}?category=phones" class="empty-cat-pill" onclick="closeCartDrawer()">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-1px; margin-right:3px;"><rect x="5" y="2" width="14" height="20" rx="3.5"></rect><circle cx="12" cy="18" r="0.8" fill="currentColor"></circle></svg>
                        <span>{{ $locale === 'km' ? 'ទូរស័ព្ទ' : 'Phones' }}</span>
                    </a>
                    <a href="{{ route('store.products') }}?category=fashion" class="empty-cat-pill" onclick="closeCartDrawer()">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-1px; margin-right:3px;"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        <span>{{ $locale === 'km' ? 'ម៉ូដសម្លៀកបំពាក់' : 'Fashion' }}</span>
                    </a>
                </div>

                <a href="{{ route('store.products') }}" class="btn-drawer-browse" onclick="closeCartDrawer()">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" style="display:inline-block; vertical-align:-2px; margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                    <span>{{ $locale === 'km' ? 'ចាប់ផ្តើមទិញទំនិញឥឡូវនេះ' : 'Start Shopping Now' }}</span>
                </a>

                <!-- Trending Recommendations Inside Drawer -->
                <div class="drawer-recommendations">
                    <div class="rec-title">
                        <span>
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="#e11d48" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-2px; margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                            {{ $locale === 'km' ? 'ទំនិញពេញនិយមណែនាំ' : 'Recommended For You' }}
                        </span>
                    </div>
                    <div class="rec-list">
                        <div class="rec-card">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=150&q=80" alt="Amber Gold ANC Headphones" class="rec-img">
                            <div class="rec-info">
                                <div class="rec-name">{{ $locale === 'km' ? 'កាសប៊្លូធូស Amber Gold ANC' : 'Amber Gold ANC Headphones' }}</div>
                                <div class="rec-price">$42.00 <span class="rec-old-price">$55.00</span></div>
                            </div>
                            <button type="button" class="btn-rec-add" onclick="storeAddToCart('1', 'កាសប៊្លូធូស Amber Gold & Black, ANC', 42.00, 1, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=85')">
                                + {{ $locale === 'km' ? 'បន្ថែម' : 'Add' }}
                            </button>
                        </div>
                        <div class="rec-card">
                            <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=150&q=80" alt="Everyday Backpack" class="rec-img">
                            <div class="rec-info">
                                <div class="rec-name">{{ $locale === 'km' ? 'កាតាបស្ពាយ Canvas Backpack' : 'Modern Canvas Backpack' }}</div>
                                <div class="rec-price">$28.50 <span class="rec-old-price">$38.00</span></div>
                            </div>
                            <button type="button" class="btn-rec-add" onclick="storeAddToCart('2', 'កាតាបស្ពាយ Canvas Backpack', 28.50, 1, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1000&q=80')">
                                + {{ $locale === 'km' ? 'បន្ថែម' : 'Add' }}
                            </button>
                        </div>
                        <div class="rec-card">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=150&q=80" alt="Smart Watch Pro" class="rec-img">
                            <div class="rec-info">
                                <div class="rec-name">{{ $locale === 'km' ? 'នាឡិកាឆ្លាតវៃ Smart Watch Pro' : 'Smart Fitness Watch Pro' }}</div>
                                <div class="rec-price">$35.00 <span class="rec-old-price">$45.00</span></div>
                            </div>
                            <button type="button" class="btn-rec-add" onclick="storeAddToCart('3', 'នាឡិកាឆ្លាតវៃ Smart Watch Pro', 35.00, 1, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1000&q=80')">
                                + {{ $locale === 'km' ? 'បន្ថែម' : 'Add' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Footer -->
        <div class="cart-drawer-footer" id="cartDrawerFooter">
            <!-- Promo Coupon Code Strip -->
            <div class="drawer-coupon-wrap">
                <div class="drawer-coupon-input-group">
                    <span class="coupon-icon">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#245943" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <circle cx="7" cy="7" r="1.5"></circle>
                        </svg>
                    </span>
                    <input type="text" id="drawerCouponInput" placeholder="{{ $locale === 'km' ? 'កូដបញ្ចុះតម្លៃ (ឧ. DARA10)' : 'Promo Code (e.g. DARA10)' }}" autocomplete="off">
                    <button type="button" id="btnApplyDrawerCoupon" onclick="applyDrawerCoupon()">
                        {{ $locale === 'km' ? 'អនុវត្ត' : 'Apply' }}
                    </button>
                </div>
                <div id="drawerCouponNotice" class="coupon-notice" style="display: none;"></div>
            </div>

            <div class="drawer-summary-card">
                <div class="drawer-subtotal-row">
                    <span>{{ $locale === 'km' ? 'តម្លៃទំនិញសរុប (Subtotal)' : 'Subtotal' }}</span>
                    <div style="text-align: right;">
                        <strong id="drawerSubtotal">$0.00</strong>
                        <small id="drawerSubtotalKhr" style="display: block; font-size: 11px; color: #16a34a; font-weight: 700;">≈ 0 KHR</small>
                    </div>
                </div>
                <div id="drawerDiscountRow" class="drawer-subtotal-row" style="display: none; color: #dc2626;">
                    <span>{{ $locale === 'km' ? 'បញ្ចុះតម្លៃ (Discount)' : 'Discount' }}</span>
                    <strong id="drawerDiscountAmount">-$0.00</strong>
                </div>
                <div class="drawer-subtotal-row delivery-row">
                    <span>{{ $locale === 'km' ? 'ការដឹកជញ្ជូន (Delivery)' : 'Delivery' }}</span>
                    <span id="drawerDeliveryNotice" class="delivery-val-pill">Calculated at checkout</span>
                </div>
            </div>

            <a href="{{ route('store.checkout') }}" class="btn-drawer-checkout">
                <span class="checkout-label">{{ $locale === 'km' ? 'បន្តទៅទូទាត់ប្រាក់ (Checkout)' : 'Proceed to Checkout' }} ➔</span>
                <span id="drawerCheckoutTotal" class="drawer-btn-total">$0.00</span>
            </a>

            <!-- Security & Trust Badges Strip -->
            <div class="drawer-trust-badges">
                <span class="drawer-trust-item">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#2563eb" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span>{{ $locale === 'km' ? 'ទូទាត់សុវត្ថិភាព 100%' : 'Secure Checkout' }}</span>
                </span>
                <span class="drawer-trust-item">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#d97706" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    <span>{{ $locale === 'km' ? 'ដឹកជញ្ជូនរហ័ស' : 'Fast Shipping' }}</span>
                </span>
                <span class="drawer-trust-item">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="#10b981" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    <span>{{ $locale === 'km' ? 'ប្តូរទំនិញ 7 ថ្ងៃ' : '7-Day Return' }}</span>
                </span>
            </div>

            <button type="button" class="btn-drawer-continue" onclick="closeCartDrawer()">
                ← {{ $locale === 'km' ? 'បន្តការទិញទំនិញផ្សេងទៀត' : 'Continue Shopping' }}
            </button>
        </div>
    </aside>

    <style>
    /* Header Cart Button */
    .header-cart-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .header-cart-button:hover {
        border-color: #245943;
        background: rgba(36, 89, 67, 0.04);
        transform: translateY(-1px);
    }
    .cart-icon-box {
        position: relative;
        display: inline-flex;
        align-items: center;
        color: #10291f;
    }
    .cart-count-bubble {
        position: absolute;
        top: -6px;
        right: -8px;
        background: #d81e28;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        min-width: 17px;
        height: 17px;
        line-height: 17px;
        text-align: center;
        border-radius: 999px;
        padding: 0 4px;
        border: 2px solid #ffffff;
    }
    .cart-text-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.1;
    }
    .cart-text-wrap small {
        font-size: 10px;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
    }
    .header-cart-total {
        font-size: 13px;
        color: #10291f;
        font-weight: 800;
    }

    /* Cart Drawer Overhaul */
    .cart-drawer-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 9998;
        animation: fadeInBackdrop 0.25s ease;
    }
    @keyframes fadeInBackdrop {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .cart-drawer-panel {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        width: 440px;
        max-width: 95vw;
        background: #ffffff;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        box-shadow: -12px 0 40px rgba(0, 0, 0, 0.18);
        animation: slideInRightDrawer 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideInRightDrawer {
        from { transform: translateX(100%); }
        to { transform: translateX(0); }
    }
    .cart-drawer-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }
    .cart-drawer-title-box {
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .drawer-header-icon {
        font-size: 20px;
        display: inline-flex;
    }
    .cart-drawer-title-box h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }
    .drawer-count-badge {
        background: #173e2c;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .cart-drawer-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .btn-drawer-clear {
        background: #fef2f2;
        border: 1px solid #fee2e2;
        color: #dc2626;
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-drawer-clear:hover {
        background: #fee2e2;
        color: #b91c1c;
    }
    .cart-drawer-close {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        color: #64748b;
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .cart-drawer-close:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: #ffffff;
        transform: rotate(90deg);
    }

    /* Free Shipping Gamification Bar */
    .drawer-free-shipping-bar {
        background: #f0fdf4;
        border-bottom: 1px solid #dcfce7;
        padding: 12px 20px;
    }
    .drawer-fs-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #15803d;
        line-height: 1.3;
    }
    .drawer-fs-badge {
        font-size: 10.5px;
        font-weight: 800;
        background: #dcfce7;
        color: #166534;
        padding: 1px 7px;
        border-radius: 999px;
    }
    .drawer-fs-track {
        height: 6px;
        background: #e2e8f0;
        border-radius: 999px;
        margin-top: 8px;
        overflow: hidden;
        position: relative;
    }
    .drawer-fs-fill {
        height: 100%;
        background: linear-gradient(90deg, #16a34a 0%, #22c55e 100%);
        border-radius: 999px;
        transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }
    .drawer-fs-fill::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: fsShimmer 2s infinite;
    }
    @keyframes fsShimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Drawer Body */
    .cart-drawer-body {
        flex: 1;
        overflow-y: auto;
        padding: 14px 18px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }
    .drawer-item-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        margin-bottom: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        transition: all 0.2s ease;
    }
    .drawer-item-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .drawer-item-img {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        object-fit: cover;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }
    .drawer-item-card:hover .drawer-item-img {
        transform: scale(1.03);
    }
    .drawer-item-info {
        flex: 1;
        min-width: 0;
    }
    .drawer-item-title {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
    }
    .drawer-item-price-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }
    .drawer-item-price {
        font-size: 13.5px;
        font-weight: 800;
        color: #10291f;
    }
    .drawer-item-unit {
        font-size: 11px;
        color: #64748b;
    }
    .drawer-qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        margin-top: 6px;
        background: #f8fafc;
        overflow: hidden;
    }
    .stepper-btn {
        background: transparent;
        border: none;
        width: 26px;
        height: 26px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        transition: background 0.15s;
    }
    .stepper-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .stepper-val {
        font-size: 12.5px;
        font-weight: 800;
        padding: 0 8px;
        color: #0f172a;
        min-width: 22px;
        text-align: center;
    }
    .drawer-item-remove {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #94a3b8;
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .drawer-item-remove:hover {
        color: #ef4444;
        background: #fee2e2;
        border-color: #fecaca;
    }

    /* Modern Empty State */
    .drawer-empty-box {
        text-align: center;
        padding: 24px 12px;
    }
    .drawer-empty-art {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-art-glow {
        position: absolute;
        inset: 0;
        background: radial-gradient(circle, rgba(22, 163, 74, 0.2) 0%, rgba(22, 163, 74, 0) 70%);
        border-radius: 50%;
        animation: pulseArtGlow 2.5s infinite;
    }
    @keyframes pulseArtGlow {
        0%, 100% { transform: scale(0.9); opacity: 0.6; }
        50% { transform: scale(1.2); opacity: 1; }
    }
    .empty-art-icon {
        font-size: 46px;
        position: relative;
        z-index: 2;
        animation: floatBag 3s ease-in-out infinite;
    }
    @keyframes floatBag {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    .drawer-empty-box h4 {
        font-size: 16.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
    }
    .drawer-empty-box p {
        font-size: 12.5px;
        color: #64748b;
        margin: 0 0 16px 0;
        line-height: 1.45;
        max-width: 320px;
        margin-left: auto;
        margin-right: auto;
    }
    .empty-quick-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        justify-content: center;
        margin-bottom: 18px;
    }
    .empty-cat-pill {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .empty-cat-pill:hover {
        background: #173e2c;
        border-color: #173e2c;
        color: #ffffff;
        transform: translateY(-1px);
    }
    .btn-drawer-browse {
        display: block;
        background: #173e2c;
        color: #ffffff;
        font-weight: 800;
        font-size: 13.5px;
        padding: 12px 20px;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(23, 62, 44, 0.25);
        transition: all 0.2s ease;
    }
    .btn-drawer-browse:hover {
        background: #245943;
        color: #ffffff;
        transform: translateY(-1px);
    }

    /* Recommendations inside empty drawer */
    .drawer-recommendations {
        margin-top: 26px;
        text-align: left;
        border-top: 1px dashed #e2e8f0;
        padding-top: 18px;
    }
    .rec-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .rec-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .rec-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.15s ease;
    }
    .rec-card:hover {
        border-color: #cbd5e1;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .rec-img {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        object-fit: cover;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .rec-info {
        flex: 1;
        min-width: 0;
    }
    .rec-name {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
    }
    .rec-price {
        font-size: 12.5px;
        font-weight: 800;
        color: #16a34a;
        margin-top: 2px;
    }
    .rec-old-price {
        font-size: 11px;
        color: #94a3b8;
        text-decoration: line-through;
        font-weight: 500;
        margin-left: 3px;
    }
    .btn-rec-add {
        background: #ffffff;
        border: 1.5px solid #173e2c;
        color: #173e2c;
        font-size: 11.5px;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .btn-rec-add:hover {
        background: #173e2c;
        color: #ffffff;
    }

    /* Drawer Footer Overhaul */
    .cart-drawer-footer {
        padding: 16px 20px 20px;
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
        box-shadow: 0 -4px 16px rgba(0,0,0,0.03);
    }
    .drawer-coupon-wrap {
        margin-bottom: 12px;
    }
    .drawer-coupon-input-group {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 3px 5px 3px 10px;
        transition: border-color 0.2s;
    }
    .drawer-coupon-input-group:focus-within {
        border-color: #173e2c;
        background: #ffffff;
    }
    .coupon-icon {
        font-size: 14px;
        margin-right: 6px;
    }
    .drawer-coupon-input-group input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
        padding: 6px 0;
    }
    .drawer-coupon-input-group button {
        background: #173e2c;
        color: #ffffff;
        border: none;
        font-size: 11.5px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 7px;
        cursor: pointer;
        transition: background 0.15s;
    }
    .drawer-coupon-input-group button:hover {
        background: #245943;
    }
    .coupon-notice {
        font-size: 11.5px;
        font-weight: 700;
        margin-top: 6px;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .coupon-notice.success {
        background: #dcfce7;
        color: #15803d;
    }
    .coupon-notice.error {
        background: #fee2e2;
        color: #dc2626;
    }
    .drawer-summary-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 12px;
    }
    .drawer-subtotal-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: #475569;
        margin-bottom: 4px;
    }
    .drawer-subtotal-row strong {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }
    .delivery-row {
        font-size: 12px;
        margin-bottom: 0;
        padding-top: 4px;
        border-top: 1px dashed #e2e8f0;
    }
    .delivery-val-pill {
        color: #16a34a;
        font-weight: 700;
        font-size: 11.5px;
    }
    .btn-drawer-checkout {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #173e2c 0%, #245943 100%);
        color: #ffffff;
        text-decoration: none;
        padding: 14px 18px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 16px rgba(23, 62, 44, 0.28);
    }
    .btn-drawer-checkout:hover {
        background: linear-gradient(135deg, #1a4934 0%, #2b6a50 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(23, 62, 44, 0.35);
    }
    .drawer-btn-total {
        background: rgba(255,255,255,0.22);
        padding: 3px 10px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
        letter-spacing: 0.3px;
    }
    .drawer-trust-badges {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 10.5px;
        color: #64748b;
        font-weight: 600;
        margin-top: 10px;
        padding: 0 4px;
    }
    .btn-drawer-continue {
        width: 100%;
        background: transparent;
        border: none;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        padding: 10px 0 0 0;
        cursor: pointer;
        text-align: center;
        transition: color 0.15s;
    }
    .btn-drawer-continue:hover {
        color: #173e2c;
    }

    /* Upgraded Mega Menu Styles */
    .nav-mega-menu {
        width: 650px !important;
        padding: 16px !important;
        border-radius: 18px !important;
        border: 1px solid #d9e7dc !important;
        box-shadow: 0 20px 48px rgba(16, 41, 31, 0.16) !important;
    }
    .mega-menu-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #edf3ee;
    }
    .mega-search-wrap {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f5f9f6;
        border: 1px solid #dce8de;
        border-radius: 10px;
        padding: 6px 10px;
        color: #64748b;
        transition: all 0.2s ease;
    }
    .mega-search-wrap:focus-within {
        background: #ffffff;
        border-color: #245943;
        box-shadow: 0 0 0 3px rgba(36, 89, 67, 0.1);
    }
    .mega-search-wrap input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 12px;
        color: #10291f;
    }
    .mega-quick-pills {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }
    .mega-quick-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
        text-decoration: none;
        transition: transform 0.15s ease;
    }
    .mega-quick-pill:hover { transform: translateY(-1px); }
    .mega-quick-pill.deal { background: #fee2e2; color: #dc2626; }
    .mega-quick-pill.new { background: #dcfce7; color: #15803d; }

    .mega-cat-icon-box.tone-rose { background: #fff1f2; color: #e11d48; }
    .mega-cat-icon-box.tone-blue { background: #eff6ff; color: #2563eb; }
    .mega-cat-icon-box.tone-teal { background: #f0fdfa; color: #0d9488; }
    .mega-cat-icon-box.tone-amber { background: #fffbeb; color: #d97706; }
    .mega-cat-icon-box.tone-purple { background: #faf5ff; color: #9333ea; }
    .mega-cat-icon-box.tone-emerald { background: #eaf3ed; color: #245943; }

    .mega-cat-count {
        font-size: 10px;
        font-weight: 800;
        padding: 1px 7px;
        border-radius: 999px;
        background: #edf4ef;
        color: #245943;
    }
    .mega-preview-product {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.14);
        margin: 10px 0 12px;
    }
    .mega-preview-product img {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        background: #ffffff;
        flex-shrink: 0;
    }
    .mega-preview-product-meta {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .mega-preview-product-meta strong {
        font-size: 11.5px;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mega-preview-product-meta span {
        font-size: 12px;
        font-weight: 800;
        color: #f4d79e;
    }
    </style>

    <script>
    // Cart Drawer Management & Enhancements
    let appliedDiscountPct = 0;

    function getStoredCart() {
        try {
            const data = JSON.parse(localStorage.getItem('dara-market-cart') || '{"count":0,"total":0,"items":[]}');
            if (Array.isArray(data.items)) return data;
        } catch (e) {}
        return { count: 0, total: 0, items: [] };
    }

    function saveStoredCart(cart) {
        cart.count = cart.items.reduce((acc, it) => acc + (parseInt(it.quantity, 10) || 1), 0);
        cart.total = cart.items.reduce((acc, it) => acc + ((parseFloat(it.price) || 0) * (parseInt(it.quantity, 10) || 1)), 0);
        localStorage.setItem('dara-market-cart', JSON.stringify(cart));
        localStorage.setItem('dara_store_cart_items', JSON.stringify(cart.items));
        updateHeaderCartUI(cart);
        renderCartDrawerItems(cart);
    }

    function updateHeaderCartUI(cart) {
        const count = cart.count || 0;
        const total = (cart.total || 0).toFixed(2);

        const headerCount = document.getElementById('headerCartCount');
        const headerTotal = document.getElementById('headerCartTotal');
        const drawerCount = document.getElementById('drawerCartCountBadge');

        if (headerCount) headerCount.textContent = count;
        if (headerTotal) headerTotal.textContent = total;
        if (drawerCount) drawerCount.textContent = count + ' មុខ';

        document.querySelectorAll('.cart-count').forEach(el => el.textContent = count);
        document.querySelectorAll('.cart-total').forEach(el => el.textContent = total);
    }

    function openCartDrawer() {
        const cart = getStoredCart();
        renderCartDrawerItems(cart);
        const backdrop = document.getElementById('cartDrawerBackdrop');
        const panel = document.getElementById('cartDrawerPanel');
        if (backdrop) backdrop.style.display = 'block';
        if (panel) panel.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCartDrawer() {
        const backdrop = document.getElementById('cartDrawerBackdrop');
        const panel = document.getElementById('cartDrawerPanel');
        if (backdrop) backdrop.style.display = 'none';
        if (panel) panel.style.display = 'none';
        document.body.style.overflow = '';
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeCartDrawer();
    });

    function renderCartDrawerItems(cart) {
        const itemsContainer = document.getElementById('cartDrawerItems');
        const emptyBox = document.getElementById('cartDrawerEmpty');
        const footer = document.getElementById('cartDrawerFooter');
        const subtotalEl = document.getElementById('drawerSubtotal');
        const subtotalKhrEl = document.getElementById('drawerSubtotalKhr');
        const checkoutTotalEl = document.getElementById('drawerCheckoutTotal');
        const clearBtn = document.getElementById('drawerClearBtn');
        const fsText = document.getElementById('drawerFsText');
        const fsFill = document.getElementById('drawerFsFill');
        const fsBadge = document.getElementById('drawerFsPercentBadge');
        const discountRow = document.getElementById('drawerDiscountRow');
        const discountAmtEl = document.getElementById('drawerDiscountAmount');
        const dlvNotice = document.getElementById('drawerDeliveryNotice');

        if (!itemsContainer) return;

        if (!cart.items || cart.items.length === 0) {
            itemsContainer.innerHTML = '';
            if (emptyBox) emptyBox.style.display = 'block';
            if (footer) footer.style.display = 'none';
            if (clearBtn) clearBtn.style.display = 'none';
            if (fsText) fsText.innerHTML = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-2px; margin-right:5px;"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>{{ $locale === "km" ? "ដឹកជញ្ជូនឥតគិតថ្លៃសម្រាប់ការកុម្ម៉ង់ចាប់ពី $35.00 ឡើងទៅ" : "Free Delivery on orders ≥ $35.00" }}';
            if (fsFill) fsFill.style.width = '0%';
            if (fsBadge) fsBadge.textContent = '0%';
            return;
        }

        if (emptyBox) emptyBox.style.display = 'none';
        if (footer) footer.style.display = 'block';
        if (clearBtn) clearBtn.style.display = 'inline-flex';

        let html = '';
        cart.items.forEach(item => {
            const price = parseFloat(item.price) || 0;
            const qty = parseInt(item.quantity, 10) || 1;
            const img = item.image || 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&auto=format&fit=crop&q=80';
            const safeName = item.name.replace(/"/g, '&quot;');

            html += `
                <div class="drawer-item-card">
                    <img src="${img}" alt="${safeName}" class="drawer-item-img" onerror="this.src='https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=100&auto=format&fit=crop&q=80'">
                    <div class="drawer-item-info">
                        <div class="drawer-item-title" title="${safeName}">${item.name}</div>
                        <div class="drawer-item-price-row">
                            <span class="drawer-item-price">$${(price * qty).toFixed(2)}</span>
                            <span class="drawer-item-unit">($${price.toFixed(2)} / មួយ)</span>
                        </div>
                        <div class="drawer-qty-stepper">
                            <button type="button" class="stepper-btn" onclick="modifyDrawerQty('${item.id}', -1)" title="បន្ថយ">−</button>
                            <span class="stepper-val">${qty}</span>
                            <button type="button" class="stepper-btn" onclick="modifyDrawerQty('${item.id}', 1)" title="បន្ថែម">+</button>
                        </div>
                    </div>
                    <button type="button" class="drawer-item-remove" onclick="removeDrawerItem('${item.id}')" title="លុបទំនិញ">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                </div>
            `;
        });

        itemsContainer.innerHTML = html;

        // Subtotal & Calculations
        const rawTotal = cart.total || 0;
        const discountVal = (appliedDiscountPct > 0) ? (rawTotal * (appliedDiscountPct / 100)) : 0;
        const finalTotal = Math.max(0, rawTotal - discountVal);
        const khrTotal = Math.round(finalTotal * 4100).toLocaleString();

        if (subtotalEl) subtotalEl.textContent = '$' + rawTotal.toFixed(2);
        if (subtotalKhrEl) subtotalKhrEl.textContent = `≈ ${khrTotal} KHR`;

        if (appliedDiscountPct > 0 && discountRow && discountAmtEl) {
            discountRow.style.display = 'flex';
            discountAmtEl.textContent = `-$${discountVal.toFixed(2)} (${appliedDiscountPct}%)`;
        } else if (discountRow) {
            discountRow.style.display = 'none';
        }

        if (checkoutTotalEl) checkoutTotalEl.textContent = '$' + finalTotal.toFixed(2);

        // Free shipping progression
        if (rawTotal >= 35.00) {
            if (fsText) fsText.innerHTML = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-2px; margin-right:5px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg><strong>{{ $locale === "km" ? "អបអរសាទរ! ដឹកជញ្ជូនឥតគិតថ្លៃ" : "FREE Delivery Unlocked!" }}</strong>';
            if (fsFill) fsFill.style.width = '100%';
            if (fsBadge) fsBadge.textContent = '100% ✓';
            if (dlvNotice) {
                dlvNotice.textContent = '{{ $locale === "km" ? "ឥតគិតថ្លៃ (FREE)" : "FREE" }}';
                dlvNotice.style.color = '#16a34a';
            }
        } else {
            const diff = 35.00 - rawTotal;
            if (fsText) fsText.innerHTML = `<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block; vertical-align:-2px; margin-right:5px;"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>{{ $locale === "km" ? "ទិញថែម" : "Add" }} <strong>$${diff.toFixed(2)}</strong> {{ $locale === "km" ? "ទៀត ដើម្បីទទួលបាន ដឹកជញ្ជូនឥតគិតថ្លៃ!" : "more for FREE Delivery!" }}`;
            const pct = Math.min(100, Math.round((rawTotal / 35.00) * 100));
            if (fsFill) fsFill.style.width = pct + '%';
            if (fsBadge) fsBadge.textContent = pct + '%';
            if (dlvNotice) {
                dlvNotice.textContent = '{{ $locale === "km" ? "គណនាក្នុងទំព័រ Checkout" : "Calculated at checkout" }}';
                dlvNotice.style.color = '#64748b';
            }
        }
    }

    function modifyDrawerQty(id, delta) {
        const cart = getStoredCart();
        const item = cart.items.find(it => String(it.id) === String(id));
        if (item) {
            item.quantity = (parseInt(item.quantity, 10) || 1) + delta;
            if (item.quantity <= 0) {
                cart.items = cart.items.filter(it => String(it.id) !== String(id));
            }
            saveStoredCart(cart);
        }
    }

    function removeDrawerItem(id) {
        const cart = getStoredCart();
        cart.items = cart.items.filter(it => String(it.id) !== String(id));
        saveStoredCart(cart);
    }

    function clearWholeCart() {
        if (confirm('{{ $locale === "km" ? "តើលោកអ្នកពិតជាចង់សម្អាតទំនិញទាំងអស់ចេញពីកន្ត្រកមែនទេ?" : "Are you sure you want to clear all items in your cart?" }}')) {
            const emptyCart = { count: 0, total: 0, items: [] };
            appliedDiscountPct = 0;
            saveStoredCart(emptyCart);
        }
    }

    // Apply Coupon Code
    function applyDrawerCoupon() {
        const input = document.getElementById('drawerCouponInput');
        const notice = document.getElementById('drawerCouponNotice');
        if (!input || !notice) return;

        const code = input.value.trim().toUpperCase();
        if (!code) return;

        if (code === 'DARA10') {
            appliedDiscountPct = 10;
            notice.className = 'coupon-notice success';
            notice.textContent = '✓ {{ $locale === "km" ? "ទទួលបានការបញ្ចុះតម្លៃ 10% ដោយជោគជ័យ!" : "10% Discount applied successfully!" }}';
            notice.style.display = 'block';
        } else if (code === 'FREESHIP') {
            appliedDiscountPct = 5;
            notice.className = 'coupon-notice success';
            notice.textContent = '✓ {{ $locale === "km" ? "ទទួលបានការបញ្ចុះតម្លៃពិសេស $1.50!" : "Special Free Shipping coupon applied!" }}';
            notice.style.display = 'block';
        } else {
            appliedDiscountPct = 0;
            notice.className = 'coupon-notice error';
            notice.textContent = '✕ {{ $locale === "km" ? "កូដមិនត្រឹមត្រូវ ឬផុតកំណត់!" : "Invalid or expired coupon code." }}';
            notice.style.display = 'block';
        }

        renderCartDrawerItems(getStoredCart());
    }

    // Global Add To Cart Bridge
    window.storeAddToCart = function(id, name, price, qty, image) {
        const cart = getStoredCart();
        const existing = cart.items.find(it => String(it.id) === String(id) && it.name === name);
        if (existing) {
            existing.quantity += (parseInt(qty, 10) || 1);
        } else {
            cart.items.push({
                id: String(id),
                name: name,
                price: parseFloat(price) || 0,
                quantity: parseInt(qty, 10) || 1,
                image: image || ''
            });
        }
        saveStoredCart(cart);
        openCartDrawer();
        if (typeof showToast === 'function') {
            showToast(`${name} {{ $locale === "km" ? "បានបញ្ចូលទៅកន្ត្រក!" : "added to cart!" }}`);
        }
    };

    window.handleProductCardAdd = function(btn, e, id, name, price, img) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (typeof window.storeAddToCart === 'function') {
            window.storeAddToCart(id, name, price, 1, img);
        }
        if (btn && !btn.classList.contains('is-added')) {
            btn.classList.add('is-added');
            const cartSvg = btn.querySelector('.cart-icon-svg');
            const checkSvg = btn.querySelector('.check-icon-svg');
            const txt = btn.querySelector('.quick-add-text');
            const orig = txt ? txt.textContent : '';
            if (cartSvg) cartSvg.style.display = 'none';
            if (checkSvg) checkSvg.style.display = 'block';
            if (txt) txt.textContent = (document.documentElement.lang === 'km' ? 'បានបន្ថែម ✓' : 'Added ✓');
            setTimeout(function() {
                btn.classList.remove('is-added');
                if (cartSvg) cartSvg.style.display = 'block';
                if (checkSvg) checkSvg.style.display = 'none';
                if (txt) txt.textContent = orig;
            }, 1400);
        }
    };

    // Robust Global Mobile Nav Drawer Toggle
    window.toggleMobileNav = function(forceOrEvent) {
        if (forceOrEvent && forceOrEvent.preventDefault) {
            forceOrEvent.preventDefault();
            forceOrEvent.stopPropagation();
        }
        const nav = document.querySelector('.main-nav');
        const btn = document.querySelector('.menu-toggle');
        const header = document.querySelector('.site-header');
        if (!nav) return;
        const willOpen = (typeof forceOrEvent === 'boolean') ? forceOrEvent : !nav.classList.contains('is-open');
        nav.classList.toggle('is-open', willOpen);
        if (header) {
            header.classList.toggle('has-menu-open', willOpen);
        }
        if (btn) {
            btn.classList.toggle('is-active', willOpen);
            btn.setAttribute('aria-expanded', String(willOpen));
        }
        document.body.style.overflow = willOpen ? 'hidden' : '';
    };

    window.closeMobileNav = function() {
        window.toggleMobileNav(false);
    };

    // Mobile Account Bottom Sheet Toggle
    window.toggleMobileAccountSheet = function(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        if (window.innerWidth > 768) {
            toggleAccountMenu();
            return;
        }
        const sheet = document.getElementById('mobileAccountSheet');
        const backdrop = document.getElementById('mobileAccountBackdrop');
        if (!sheet) return;
        const isVisible = sheet.style.display !== 'none';
        if (isVisible) {
            sheet.style.display = 'none';
            if (backdrop) backdrop.style.display = 'none';
            document.body.style.overflow = '';
        } else {
            sheet.style.display = 'flex';
            if (backdrop) backdrop.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeMobileAccountSheet = function() {
        const sheet = document.getElementById('mobileAccountSheet');
        const backdrop = document.getElementById('mobileAccountBackdrop');
        if (sheet) sheet.style.display = 'none';
        if (backdrop) backdrop.style.display = 'none';
        document.body.style.overflow = '';
    };

    window.toggleAccountMenu = function() {
        const menu = document.getElementById('accountDropdownMenu');
        if (!menu) return;
        const isShown = menu.style.display === 'block';
        menu.style.display = isShown ? 'none' : 'block';
    };

    window.toggleCategoryMegaMenu = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const mega = document.getElementById('navMegaMenu');
        const btn = document.getElementById('navCategoryTriggerBtn');
        if (!mega) return;
        const isShown = mega.style.display === 'block';
        mega.style.display = isShown ? 'none' : 'block';
        if (btn) btn.classList.toggle('is-open', !isShown);
        if (!isShown) {
            const search = document.getElementById('megaCategorySearch');
            if (search) {
                search.value = '';
                filterMegaCategories('');
                setTimeout(() => search.focus(), 40);
            }
        }
    };

    window.filterMegaCategories = function(query) {
        const q = (query || '').trim().toLowerCase();
        const items = document.querySelectorAll('#megaCategoryList .mega-cat-item');
        items.forEach(item => {
            const hay = item.dataset.catSearch || '';
            item.style.display = (!q || hay.includes(q)) ? 'flex' : 'none';
        });
    };

    window.previewMegaCategory = function(el) {
        const card = document.getElementById('megaPromoPreview');
        if (!card || !el) return;
        const badge = document.getElementById('megaPreviewBadge');
        const title = document.getElementById('megaPreviewTitle');
        const desc = document.getElementById('megaPreviewDesc');
        const btn = document.getElementById('megaPreviewBtn');
        const cta = document.getElementById('megaPreviewCta');
        const prodWrap = document.getElementById('megaPreviewProduct');
        const prodImg = document.getElementById('megaPreviewImg');
        const prodName = document.getElementById('megaPreviewProdName');
        const prodPrice = document.getElementById('megaPreviewProdPrice');

        const count = el.dataset.count || '0';
        const isKm = document.documentElement.lang === 'km';
        if (badge) badge.textContent = count > 0 ? `${count} ${isKm ? 'មុខទំនិញ' : 'ITEMS'}` : 'CATEGORY';
        if (title) title.textContent = el.dataset.title || '';
        if (desc) desc.textContent = el.dataset.sub || '';
        if (btn) btn.href = el.dataset.url || '#';
        if (cta) cta.textContent = isKm ? `មើល${el.dataset.title}` : `Shop ${el.dataset.title}`;

        if (prodWrap && el.dataset.featImg && el.dataset.featName) {
            prodImg.src = el.dataset.featImg;
            prodImg.alt = el.dataset.featName;
            prodName.textContent = el.dataset.featName;
            prodPrice.textContent = el.dataset.featPrice ? `$${el.dataset.featPrice}` : '';
            prodWrap.style.display = 'flex';
        } else if (prodWrap) {
            prodWrap.style.display = 'none';
        }
    };

    window.resetMegaPreview = function() {
        const card = document.getElementById('megaPromoPreview');
        if (!card) return;
        const badge = document.getElementById('megaPreviewBadge');
        const title = document.getElementById('megaPreviewTitle');
        const desc = document.getElementById('megaPreviewDesc');
        const btn = document.getElementById('megaPreviewBtn');
        const cta = document.getElementById('megaPreviewCta');
        const prodWrap = document.getElementById('megaPreviewProduct');

        if (badge) badge.textContent = card.dataset.defaultBadge || 'HOT DEAL';
        if (title) title.textContent = card.dataset.defaultTitle || 'Collection Trend';
        if (desc) desc.textContent = card.dataset.defaultDesc || '';
        if (btn) btn.href = card.dataset.defaultUrl || '#';
        if (cta) cta.textContent = card.dataset.defaultCta || 'Explore All';
        if (prodWrap) prodWrap.style.display = 'none';
    };

    window.openCartModal = function() {
        if (typeof openCartDrawer === 'function') {
            openCartDrawer();
        }
    };

    document.addEventListener('click', function(e) {
        const accountWrap = document.querySelector('.account-dropdown-wrapper');
        const accountMenu = document.getElementById('accountDropdownMenu');
        if (accountMenu && accountWrap && !accountWrap.contains(e.target)) {
            accountMenu.style.display = 'none';
        }

        const catWrap = document.querySelector('.nav-category-dropdown-wrapper');
        const catMenu = document.getElementById('navMegaMenu');
        const catBtn = document.getElementById('navCategoryTriggerBtn');
        if (catMenu && catWrap && !catWrap.contains(e.target)) {
            catMenu.style.display = 'none';
            if (catBtn) catBtn.classList.remove('is-open');
        }
    });

    window.handleAccountButtonClick = function(event) {
        if (window.innerWidth <= 768) {
            toggleMobileAccountSheet(event);
        } else {
            toggleAccountMenu();
        }
    };

    window.handleNavNewArrivals = function(e) {
        const isHome = window.location.pathname === '/' || window.location.pathname.endsWith('/home') || window.location.pathname === '';
        const section = document.getElementById('new-arrivals');
        if (isHome && section) {
            e.preventDefault();
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            section.classList.add('deal-highlight-flash');
            setTimeout(() => section.classList.remove('deal-highlight-flash'), 1800);
            window.closeMobileNav();
        }
    };

    window.handleNavDeals = function(e) {
        const isHome = window.location.pathname === '/' || window.location.pathname.endsWith('/home') || window.location.pathname === '';
        const target = document.getElementById('featured') || document.getElementById('dailyDealWidget');
        if (isHome && target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            target.classList.add('deal-highlight-flash');
            setTimeout(() => target.classList.remove('deal-highlight-flash'), 1800);
            window.closeMobileNav();
        }
    };

    window.handleNavWhyUs = function(e) {
        const isHome = window.location.pathname === '/' || window.location.pathname.endsWith('/home') || window.location.pathname === '';
        const target = document.getElementById('why-us');
        if (isHome && target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            target.classList.add('deal-highlight-flash');
            setTimeout(() => target.classList.remove('deal-highlight-flash'), 1800);
            window.closeMobileNav();
        }
    };

    window.handleBottomNavDeals = function(e) {
        const featured = document.getElementById('featured');
        const currentPath = window.location.pathname;
        if (featured && (currentPath === '/' || currentPath.endsWith('/home') || currentPath === '')) {
            e.preventDefault();
            featured.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.closeMobileNav();
        }
    };

    // Close mobile nav drawer when tapping outside on backdrop
    document.querySelector('.main-nav')?.addEventListener('click', function(e) {
        if (e.target === this) {
            window.closeMobileNav();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            window.closeMobileNav();
            window.closeMobileAccountSheet();
            if (typeof closeLoginModal === 'function') closeLoginModal();
        }
    });

    window.openLoginModal = function(e) {
        const modal = document.getElementById('loginModal');
        if (!modal) return;
        if (e) e.preventDefault();
        const accountMenu = document.getElementById('accountDropdownMenu');
        if (accountMenu) accountMenu.style.display = 'none';
        window.closeMobileAccountSheet();
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        const emailInput = document.getElementById('modal_login_email');
        if (emailInput) setTimeout(() => emailInput.focus(), 60);
    };

    window.closeLoginModal = function() {
        const modal = document.getElementById('loginModal');
        if (modal) modal.style.display = 'none';
        document.body.style.overflow = '';
    };

    window.toggleModalPassword = function(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input || !btn) return;
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');
        if (input.type === 'password') {
            input.type = 'text';
            if (eyeOpen) eyeOpen.style.display = 'none';
            if (eyeClosed) eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            if (eyeOpen) eyeOpen.style.display = 'block';
            if (eyeClosed) eyeClosed.style.display = 'none';
        }
    };

    // Initialize UI on load
    document.addEventListener('DOMContentLoaded', function() {
        const cart = getStoredCart();
        updateHeaderCartUI(cart);
    });
    </script>

    <!-- Mobile Account Bottom Sheet Modal -->
    <div id="mobileAccountBackdrop" class="mobile-account-backdrop" onclick="closeMobileAccountSheet()" style="display: none;"></div>
    <div id="mobileAccountSheet" class="mobile-account-sheet" style="display: none;" role="dialog" aria-modal="true" aria-label="Account details">
        <div class="mobile-sheet-drag-handle"></div>
        <div class="mobile-sheet-header">
            <h3 class="mobile-sheet-title">{{ auth()->check() ? ($locale === 'km' ? 'គណនីរបស់អ្នក' : 'My Account') : ($locale === 'km' ? 'សូមស្វាគមន៍មកកាន់ Collection Trend' : 'Welcome to Collection Trend') }}</h3>
            <button type="button" class="mobile-sheet-close" onclick="closeMobileAccountSheet()" aria-label="Close">✕</button>
        </div>
        <div class="mobile-sheet-body">
            @if(auth()->check())
                <div class="account-menu-profile-card">
                    <div class="menu-avatar-wrap">
                        @if(auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="menu-avatar-img" referrerpolicy="no-referrer">
                        @else
                            <span class="menu-avatar-letter">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                        <span class="menu-online-badge" title="Online"></span>
                    </div>
                    <div class="menu-profile-details">
                        <h4 class="menu-user-name">{{ auth()->user()->name }}</h4>
                        <span class="menu-user-email">{{ auth()->user()->email }}</span>
                        <div class="menu-tier-pill">
                            @if(auth()->user()->is_admin)
                                <span class="tier-tag tier-admin">🛡️ Store Admin</span>
                            @else
                                <span class="tier-tag tier-vip">⭐ VIP Member</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="account-menu-list">
                    <a href="{{ route('account.show') }}" class="account-menu-item" onclick="closeMobileAccountSheet()">
                        <span class="menu-item-icon icon-profile">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </span>
                        <div class="menu-item-content">
                            <strong>{{ $locale === 'km' ? 'ព័ត៌មានគណនី (My Profile)' : 'My Profile' }}</strong>
                            <small>{{ $locale === 'km' ? 'កែប្រែទិន្នន័យ & អាសយដ្ឋាន' : 'Personal info & address' }}</small>
                        </div>
                        <span class="menu-item-arrow">›</span>
                    </a>

                    <a href="{{ route('account.show') }}#orders" class="account-menu-item" onclick="closeMobileAccountSheet()">
                        <span class="menu-item-icon icon-orders">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        </span>
                        <div class="menu-item-content">
                            <strong>{{ $locale === 'km' ? 'ប្រវត្តិការកម្ម៉ង់' : 'My Orders' }}</strong>
                            <small>{{ $locale === 'km' ? 'ពិនិត្យទំនិញដែលបានទិញ' : 'View order history' }}</small>
                        </div>
                        <span class="menu-item-arrow">›</span>
                    </a>

                    <button type="button" class="account-menu-item" onclick="closeMobileAccountSheet(); openTrackOrderModal();">
                        <span class="menu-item-icon icon-track">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                        </span>
                        <div class="menu-item-content">
                            <strong>{{ $locale === 'km' ? 'តាមដានការដឹកជញ្ជូន' : 'Track Order' }}</strong>
                            <small>{{ $locale === 'km' ? 'ពិនិត្យទីតាំងកញ្ចប់ទំនិញ' : 'Live shipment status' }}</small>
                        </div>
                        <span class="menu-item-arrow">›</span>
                    </button>

                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="account-menu-item admin-highlight" onclick="closeMobileAccountSheet()">
                            <span class="menu-item-icon icon-admin">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                            </span>
                            <div class="menu-item-content">
                                <strong>{{ $locale === 'km' ? 'ផ្ទាំងគ្រប់គ្រង Admin' : 'Admin Dashboard' }}</strong>
                                <small>{{ $locale === 'km' ? 'គ្រប់គ្រងហាង និងទំនិញ' : 'Manage store & orders' }}</small>
                            </div>
                            <span class="menu-item-arrow">↗</span>
                        </a>
                    @endif

                    <div class="account-menu-divider"></div>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="account-menu-item logout-btn">
                            <span class="menu-item-icon icon-logout">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            </span>
                            <div class="menu-item-content">
                                <strong>{{ $locale === 'km' ? 'ចាកចេញពីគណនី' : 'Sign Out' }}</strong>
                            </div>
                        </button>
                    </form>
                </div>
            @else
                <!-- Guest VIP Welcome Banner -->
                <div class="mobile-guest-vip-card">
                    <div class="vip-card-glow"></div>
                    <div class="vip-badge-row">
                        <span class="vip-star-badge">⭐ {{ $locale === 'km' ? 'កាដូស្វាគមន៍សមាជិកថ្មី' : 'VIP Welcome Offer' }}</span>
                        <span class="vip-amount-badge">+$15</span>
                    </div>
                    <h4>{{ $locale === 'km' ? 'ចុះឈ្មោះថ្ងៃនេះ ទទួលបាន $15 ភ្លាមៗ' : 'Claim $15 OFF Your First Order' }}</h4>
                    <p>{{ $locale === 'km' ? 'ចូលរួមជាសមាជិកដើម្បីទទួលបានការបញ្ចុះតម្លៃពិសេស សន្សំពិន្ទុ និងតាមដានការបញ្ជាទិញ' : 'Join VIP club for secret discounts, rewards points & fast shipment tracking.' }}</p>
                </div>

                <div class="guest-cta-buttons-stacked">
                    <a href="{{ route('register') }}" class="guest-btn-register-primary" onclick="closeMobileAccountSheet()">
                        <span>✨ {{ $locale === 'km' ? 'ចុះឈ្មោះបង្កើតគណនី (Create Account)' : 'Create New Account' }}</span>
                        <span class="guest-bonus-pill">+$15</span>
                    </a>
                    <a href="{{ route('login') }}" class="guest-btn-signin-secondary" onclick="openLoginModal(event)">
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                        <span>{{ $locale === 'km' ? 'ចូលគណនីដែលមានស្រាប់ (Sign In)' : 'Sign In to Your Account' }}</span>
                    </a>
                </div>

                <div class="account-menu-list guest-links">
                    <form action="{{ route('demo.login') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="account-menu-item demo-login-item" style="display: none !important;">
                            <span class="menu-item-icon icon-demo">⚡</span>
                            <div class="menu-item-content">
                                <strong>{{ $locale === 'km' ? 'សាកល្បង Demo (1-Click)' : '1-Click Demo Login' }}</strong>
                                <small>{{ $locale === 'km' ? 'ចូលភ្លាមៗមិនបាច់វាយពាក្យសម្ងាត់' : 'Instant test account' }}</small>
                            </div>
                            <span class="menu-item-arrow">›</span>
                        </button>
                    </form>

                    <button type="button" class="account-menu-item" onclick="closeMobileAccountSheet(); openTrackOrderModal();">
                        <span class="menu-item-icon icon-track">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                        </span>
                        <div class="menu-item-content">
                            <strong>{{ $locale === 'km' ? 'តាមដានការបញ្ជាទិញ' : 'Track Order' }}</strong>
                        </div>
                        <span class="menu-item-arrow">›</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (Phones Only) -->
    <nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
        <a href="{{ route('store.home') }}" class="bottom-nav-item {{ request()->routeIs('store.home') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            <span>{{ $locale === 'km' ? 'ទំព័រដើម' : 'Home' }}</span>
        </a>

        <a href="{{ route('store.categories') }}" class="bottom-nav-item {{ request()->routeIs('store.categories') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="3" width="7" height="7" rx="1.5"></rect><rect x="14" y="14" width="7" height="7" rx="1.5"></rect><rect x="3" y="14" width="7" height="7" rx="1.5"></rect></svg>
            <span>{{ $locale === 'km' ? 'ប្រភេទទំនិញ' : 'Categories' }}</span>
        </a>

        <a href="{{ route('store.deals') }}" class="bottom-nav-item bottom-nav-highlight {{ request()->routeIs('store.deals') ? 'active' : '' }}">
            <span class="bottom-nav-deal-badge">🔥</span>
            <span>{{ $locale === 'km' ? 'ប្រូម៉ូសិន' : 'Deals' }}</span>
        </a>

        <button type="button" class="bottom-nav-item" onclick="openCartDrawer()" title="{{ $locale === 'km' ? 'កន្ត្រកទំនិញ' : 'Shopping Cart' }}">
            <span class="bottom-nav-cart-wrap">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.5L22 8H6"></path><circle cx="10" cy="20" r="1.2"></circle><circle cx="18" cy="20" r="1.2"></circle></svg>
                <span class="bottom-cart-badge cart-count">0</span>
            </span>
            <span>{{ $locale === 'km' ? 'កន្ត្រក' : 'Cart' }}</span>
        </button>

        <button type="button" class="bottom-nav-item bottom-nav-account-trigger" onclick="toggleMobileAccountSheet(event)" title="{{ $locale === 'km' ? 'គណនី' : 'Account' }}">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            <span>{{ auth()->check() ? (explode(' ', auth()->user()->name)[0]) : ($locale === 'km' ? 'គណនី' : 'Account') }}</span>
        </button>
    </nav>

    <!-- Floating AI Shopping Assistant Bot -->
    <div class="ai-bot-root" id="aiBotRoot">
        <div class="ai-bot-window" id="aiBotWindow" style="display: none;" role="dialog" aria-label="AI Shopping Assistant">
            <div class="ai-bot-header">
                <div class="ai-bot-header-left">
                    <span class="ai-bot-avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none">
                            <path d="M12 2L14.2 8.2L20.5 10.5L14.2 12.8L12 19L9.8 12.8L3.5 10.5L9.8 8.2L12 2Z" fill="url(#aiGoldGrad)" stroke="#fce7b2" stroke-width="1.2" stroke-linejoin="round"/>
                            <circle cx="19" cy="5" r="1.4" fill="#fde68a"/>
                            <circle cx="5.5" cy="18.5" r="1.1" fill="#6ee7b7"/>
                            <defs>
                                <linearGradient id="aiGoldGrad" x1="3.5" y1="2" x2="20.5" y2="19" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#fef08a"/>
                                    <stop offset="1" stop-color="#d8a962"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </span>
                    <div>
                        <strong>Collection Trend AI</strong>
                        <small><span class="ai-online-dot"></span> {{ $locale === 'km' ? 'ជំនួយការទិញទំនិញ 24/7' : 'Shopping Assistant • Online' }}</small>
                    </div>
                </div>
                <div class="ai-bot-header-actions">
                    <button type="button" class="ai-bot-clear" onclick="clearAiChat()" title="{{ $locale === 'km' ? 'សម្អាតការសន្ទនា' : 'Clear chat' }}" aria-label="Clear chat">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path></svg>
                    </button>
                    <button type="button" class="ai-bot-close" onclick="toggleAiBot()" aria-label="Close AI Chat">✕</button>
                </div>
            </div>

            <div class="ai-bot-messages" id="aiBotMessages">
                <div class="ai-msg ai-msg-bot">
                    <div class="ai-msg-bubble">
                        {{ $locale === 'km'
                            ? 'សួស្តី! 👋 ខ្ញុំជាជំនួយការ AI របស់ Collection Trend។ តើអ្នកចង់ស្វែងរកទំនិញអ្វី ឬសួរអំពីប្រូម៉ូសិន និងការដឹកជញ្ជូន?'
                            : 'Hi there! 👋 I am Collection Trend AI. Ask me to find products, check deals, or help with shipping!' }}
                    </div>
                </div>
            </div>

            <div class="ai-bot-chips" id="aiBotChips">
                <button type="button" onclick="sendAiPrompt('{{ $locale === 'km' ? 'ប្រូម៉ូសិនបញ្ចុះតម្លៃ' : 'Show me deals' }}')">🔥 {{ $locale === 'km' ? 'ប្រូម៉ូសិន' : 'Deals' }}</button>
                <button type="button" onclick="sendAiPrompt('{{ $locale === 'km' ? 'ទឹកអប់' : 'Perfumes' }}')">🧴 {{ $locale === 'km' ? 'ទឹកអប់' : 'Perfumes' }}</button>
                <button type="button" onclick="sendAiPrompt('{{ $locale === 'km' ? 'ទូរស័ព្ទ' : 'Phones' }}')">📱 {{ $locale === 'km' ? 'ទូរស័ព្ទ' : 'Phones' }}</button>
                <button type="button" onclick="sendAiPrompt('{{ $locale === 'km' ? 'ការដឹកជញ្ជូន' : 'Shipping info' }}')">🚚 {{ $locale === 'km' ? 'ដឹកជញ្ជូន' : 'Shipping' }}</button>
                <button type="button" onclick="sendAiPrompt('{{ $locale === 'km' ? 'តាមដានការកុម្ម៉ង់' : 'Track order' }}')">📦 {{ $locale === 'km' ? 'តាមដាន' : 'Track' }}</button>
            </div>

            <form class="ai-bot-input-bar" onsubmit="handleAiSubmit(event)">
                <input type="text" id="aiBotInput" placeholder="{{ $locale === 'km' ? 'សួរ AI ឬស្វែងរកទំនិញ...' : 'Ask AI or search products...' }}" autocomplete="off" maxlength="300">
                <button type="submit" id="aiBotSendBtn" aria-label="Send message">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                </button>
            </form>
        </div>

        <button type="button" class="ai-bot-fab" id="aiBotFab" onclick="toggleAiBot()" aria-label="Open AI Assistant" title="{{ $locale === 'km' ? 'សួរជំនួយការ AI' : 'Ask AI Assistant' }}">
            <span class="ai-fab-pulse" aria-hidden="true"></span>
            <span class="ai-fab-icon-open" aria-hidden="true">
                <svg viewBox="0 0 48 48" width="38" height="38" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Outer Cyber Orbital Swooshes -->
                    <path d="M9.5 18.5C12.2 10.2 21.5 6.2 30.2 8.8C34.5 10.1 38 13 39.8 16.8" stroke="url(#aiArcGrad1)" stroke-width="2.1" stroke-linecap="round"/>
                    <path d="M38.5 29.5C35.8 37.8 26.5 41.8 17.8 39.2C13.5 37.9 10 35 8.2 31.2" stroke="url(#aiArcGrad2)" stroke-width="2.1" stroke-linecap="round"/>
                    <circle cx="13" cy="11.5" r="1.2" fill="#38bdf8"/>
                    <circle cx="35.5" cy="36.5" r="1.2" fill="#c084fc"/>
                    <circle cx="7.5" cy="25.5" r="0.9" fill="#818cf8"/>
                    <circle cx="40.5" cy="22.5" r="0.9" fill="#38bdf8"/>

                    <!-- Stylized 'A' -->
                    <path d="M12.5 32.5L19.2 16.5H22.8L29.5 32.5H25.7L21 20.6L16.3 32.5H12.5Z" fill="url(#aiLetterGrad)"/>
                    <!-- Faceted Cyan Gem inside 'A' -->
                    <polygon points="21,23.5 23.6,26.2 23.6,29.5 21,32.2 18.4,29.5 18.4,26.2" fill="url(#aiGemGrad)" stroke="#bae6fd" stroke-width="0.7"/>

                    <!-- Stylized 'i' stem -->
                    <rect x="31.5" y="21.5" width="3.6" height="11" rx="1" fill="url(#aiLetterGrad)"/>
                    <!-- Orbiting Gem above 'i' -->
                    <polygon points="33.3,13.5 35.6,15.5 33.3,18.2 31,15.5" fill="url(#aiGemGrad)" stroke="#e0f2fe" stroke-width="0.6"/>
                    <ellipse cx="33.3" cy="15.8" rx="4.2" ry="1.3" transform="rotate(-18 33.3 15.8)" stroke="#38bdf8" stroke-width="0.8" opacity="0.85"/>

                    <defs>
                        <linearGradient id="aiArcGrad1" x1="9" y1="8" x2="40" y2="18" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38bdf8"/>
                            <stop offset="0.55" stop-color="#818cf8"/>
                            <stop offset="1" stop-color="#c084fc"/>
                        </linearGradient>
                        <linearGradient id="aiArcGrad2" x1="39" y1="40" x2="8" y2="30" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38bdf8"/>
                            <stop offset="0.55" stop-color="#818cf8"/>
                            <stop offset="1" stop-color="#c084fc"/>
                        </linearGradient>
                        <linearGradient id="aiLetterGrad" x1="12" y1="16" x2="35" y2="33" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#38bdf8"/>
                            <stop offset="0.5" stop-color="#6366f1"/>
                            <stop offset="1" stop-color="#a855f7"/>
                        </linearGradient>
                        <linearGradient id="aiGemGrad" x1="18" y1="23" x2="24" y2="32" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#7dd3fc"/>
                            <stop offset="1" stop-color="#2563eb"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span class="ai-fab-icon-close" aria-hidden="true">✕</span>
        </button>
    </div>

    <style>
    .ai-bot-root {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 950;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }
    .ai-bot-fab {
        position: relative;
        width: 58px;
        height: 58px;
        padding: 0;
        border-radius: 50%;
        display: grid;
        place-items: center;
        border: 1.5px solid rgba(56, 189, 248, 0.55);
        background: radial-gradient(circle at 50% 40%, #171d38 0%, #090b16 100%);
        color: #ffffff;
        cursor: pointer;
        box-shadow: 0 12px 30px rgba(9, 11, 22, 0.45), 0 0 18px rgba(99, 102, 241, 0.28);
        transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .ai-bot-fab:hover {
        transform: translateY(-3px) scale(1.06);
        border-color: #38bdf8;
        box-shadow: 0 16px 36px rgba(9, 11, 22, 0.55), 0 0 26px rgba(56, 189, 248, 0.45);
    }
    .ai-fab-pulse {
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        border: 1.5px solid rgba(56, 189, 248, 0.45);
        animation: aiFabPulse 2.4s infinite ease-out;
        pointer-events: none;
    }
    @keyframes aiFabPulse {
        0% { transform: scale(0.95); opacity: 0.75; }
        70% { transform: scale(1.16); opacity: 0; }
        100% { transform: scale(1.16); opacity: 0; }
    }
    .ai-fab-icon-open {
        display: grid;
        place-items: center;
        transition: transform 0.25s ease;
    }
    .ai-bot-fab:hover .ai-fab-icon-open {
        transform: rotate(12deg) scale(1.06);
    }
    .ai-fab-icon-close {
        display: none;
        font-size: 18px;
        font-weight: 700;
        color: #f4d79e;
    }
    .ai-bot-fab.is-open .ai-fab-icon-open,
    .ai-bot-fab.is-open .ai-fab-tag,
    .ai-bot-fab.is-open .ai-fab-pulse {
        display: none;
    }
    .ai-bot-fab.is-open .ai-fab-icon-close {
        display: block;
    }
    .ai-fab-tag {
        position: absolute;
        top: -6px;
        right: -6px;
        padding: 2px 6px;
        border-radius: 999px;
        background: linear-gradient(135deg, #f4d79e 0%, #d8a962 100%);
        color: #10291f;
        font-size: 9.5px;
        font-weight: 900;
        letter-spacing: 0.4px;
        border: 1.5px solid #ffffff;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
    }
    .ai-bot-header-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ai-bot-clear {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.85);
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: background 0.15s;
    }
    .ai-bot-clear:hover { background: rgba(255, 255, 255, 0.24); color: #ffffff; }

    .ai-bot-window {
        width: 360px;
        max-width: calc(100vw - 32px);
        height: 490px;
        max-height: calc(100vh - 110px);
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #d5e3d8;
        box-shadow: 0 24px 60px -12px rgba(16, 41, 31, 0.32);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: zoomInModal 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .ai-bot-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        background: linear-gradient(135deg, #10291f 0%, #173e2c 60%, #245943 100%);
        border-bottom: 1.5px solid rgba(216, 169, 98, 0.35);
        color: #ffffff;
    }
    .ai-bot-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ai-bot-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(216, 169, 98, 0.2);
        border: 1px solid rgba(216, 169, 98, 0.45);
        color: #f4d79e;
        display: grid;
        place-items: center;
    }
    .ai-bot-header-left strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
    }
    .ai-bot-header-left small {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.78);
    }
    .ai-online-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
    }
    .ai-bot-close {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: background 0.15s;
    }
    .ai-bot-close:hover { background: rgba(255, 255, 255, 0.28); }

    .ai-bot-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        background: #f7faf8;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .ai-msg { display: flex; flex-direction: column; gap: 6px; max-width: 88%; }
    .ai-msg-bot { align-self: flex-start; }
    .ai-msg-user { align-self: flex-end; }
    .ai-msg-bubble {
        padding: 10px 13px;
        border-radius: 14px;
        font-size: 12.5px;
        line-height: 1.5;
        word-break: break-word;
    }
    .ai-msg-bot .ai-msg-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2ece4;
        border-bottom-left-radius: 4px;
    }
    .ai-msg-user .ai-msg-bubble {
        background: linear-gradient(135deg, #173e2c 0%, #245943 100%);
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .ai-products-stack {
        display: flex;
        flex-direction: column;
        gap: 7px;
        width: 100%;
    }
    .ai-prod-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #dce8de;
        transition: border-color 0.15s, transform 0.15s;
    }
    .ai-prod-card:hover {
        border-color: #245943;
        transform: translateY(-1px);
    }
    .ai-prod-link {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 0;
        text-decoration: none;
        color: inherit;
    }
    .ai-prod-add-btn {
        flex-shrink: 0;
        padding: 5px 9px;
        border-radius: 8px;
        border: 1px solid #cde0d2;
        background: #eef6f0;
        color: #173e2c;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ai-prod-add-btn:hover {
        background: #173e2c;
        color: #ffffff;
        border-color: #173e2c;
    }
    .ai-prod-card img {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .ai-prod-meta { flex: 1; min-width: 0; }
    .ai-prod-meta strong {
        display: block;
        font-size: 12px;
        color: #10291f;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ai-prod-meta span {
        font-size: 12px;
        font-weight: 800;
        color: #173e2c;
    }
    .ai-prod-meta del {
        font-size: 10.5px;
        color: #94a3b8;
        margin-left: 5px;
    }
    .ai-action-btn {
        align-self: flex-start;
        padding: 7px 12px;
        border-radius: 8px;
        border: none;
        background: #173e2c;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .ai-bot-chips {
        display: flex;
        gap: 6px;
        padding: 8px 12px;
        background: #ffffff;
        border-top: 1px solid #edf3ee;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .ai-bot-chips::-webkit-scrollbar { display: none; }
    .ai-bot-chips button {
        flex-shrink: 0;
        padding: 5px 10px;
        border-radius: 999px;
        border: 1px solid #dce8de;
        background: #f5f9f6;
        color: #173e2c;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ai-bot-chips button:hover {
        background: #173e2c;
        color: #ffffff;
        border-color: #173e2c;
    }

    .ai-bot-input-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        background: #ffffff;
        border-top: 1px solid #e6eee7;
    }
    .ai-bot-input-bar input {
        flex: 1;
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid #dce6de;
        background: #f8faf9;
        font-size: 12.5px;
        outline: none;
    }
    .ai-bot-input-bar input:focus {
        border-color: #173e2c;
        background: #ffffff;
    }
    .ai-bot-input-bar button {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #10291f 0%, #245943 100%);
        color: #ffffff;
        display: grid;
        place-items: center;
        cursor: pointer;
        flex-shrink: 0;
    }
    @media (max-width: 768px) {
        .ai-bot-root {
            right: 14px;
            bottom: 72px;
        }
        .ai-bot-window {
            height: 430px;
        }
    }
    </style>

    <script>
    window.toggleAiBot = function() {
        const win = document.getElementById('aiBotWindow');
        const fab = document.getElementById('aiBotFab');
        const input = document.getElementById('aiBotInput');
        if (!win) return;
        const isOpen = win.style.display === 'flex';
        win.style.display = isOpen ? 'none' : 'flex';
        if (fab) fab.classList.toggle('is-open', !isOpen);
        if (!isOpen && input) {
            setTimeout(() => input.focus(), 60);
        }
    };

    window.clearAiChat = function() {
        const box = document.getElementById('aiBotMessages');
        if (!box) return;
        box.innerHTML = `<div class="ai-msg ai-msg-bot"><div class="ai-msg-bubble">{{ $locale === 'km' ? 'សួស្តី! 👋 ខ្ញុំជាជំនួយការ AI របស់ Collection Trend។ តើអ្នកចង់ស្វែងរកទំនិញអ្វី ឬសួរអំពីប្រូម៉ូសិន និងការដឹកជញ្ជូន?' : 'Hi there! 👋 I am Collection Trend AI. Ask me to find products, check deals, or help with shipping!' }}</div></div>`;
    };

    window.sendAiPrompt = function(text) {
        const input = document.getElementById('aiBotInput');
        if (!input) return;
        input.value = text;
        handleAiSubmit(new Event('submit'));
    };

    window.handleAiSubmit = async function(e) {
        if (e) e.preventDefault();
        const input = document.getElementById('aiBotInput');
        const box = document.getElementById('aiBotMessages');
        if (!input || !box) return;
        const text = input.value.trim();
        if (!text) return;

        input.value = '';
        const userEl = document.createElement('div');
        userEl.className = 'ai-msg ai-msg-user';
        userEl.innerHTML = `<div class="ai-msg-bubble"></div>`;
        userEl.querySelector('.ai-msg-bubble').textContent = text;
        box.appendChild(userEl);

        const typingEl = document.createElement('div');
        typingEl.className = 'ai-msg ai-msg-bot';
        typingEl.innerHTML = `<div class="ai-msg-bubble">...</div>`;
        box.appendChild(typingEl);
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch('{{ route('store.api.ai') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: text,
                    locale: '{{ $locale }}'
                })
            });
            const data = await res.json();
            typingEl.remove();

            const botEl = document.createElement('div');
            botEl.className = 'ai-msg ai-msg-bot';

            const bubble = document.createElement('div');
            bubble.className = 'ai-msg-bubble';
            bubble.innerHTML = (data.reply || '').replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            botEl.appendChild(bubble);

            if (Array.isArray(data.products) && data.products.length > 0) {
                const stack = document.createElement('div');
                stack.className = 'ai-products-stack';
                data.products.forEach(p => {
                    const card = document.createElement('div');
                    card.className = 'ai-prod-card';
                    const fallbackImg = '{{ asset('images/store-placeholder.svg') }}';
                    const link = document.createElement('a');
                    link.className = 'ai-prod-link';
                    link.href = p.url || '#';
                    link.innerHTML = `
                        <img src="${p.image}" alt="" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}';">
                        <div class="ai-prod-meta">
                            <strong></strong>
                            <span>$${p.price}</span>${p.old_price ? `<del>$${p.old_price}</del>` : ''}
                        </div>
                    `;
                    link.querySelector('strong').textContent = p.name;

                    const addBtn = document.createElement('button');
                    addBtn.type = 'button';
                    addBtn.className = 'ai-prod-add-btn';
                    addBtn.textContent = '{{ $locale === "km" ? "+ កន្ត្រក" : "+ Cart" }}';
                    addBtn.onclick = function() {
                        if (typeof window.storeAddToCart === 'function') {
                            window.storeAddToCart(p.id, p.name, p.price, 1, p.image);
                        }
                    };

                    card.appendChild(link);
                    card.appendChild(addBtn);
                    stack.appendChild(card);
                });
                botEl.appendChild(stack);
            }

            if (data.action === 'track_order') {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ai-action-btn';
                btn.textContent = '{{ $locale === "km" ? "📦 បើកប្រអប់តាមដានការកុម្ម៉ង់" : "📦 Open Track Order" }}';
                btn.onclick = function() {
                    if (typeof openTrackOrderModal === 'function') openTrackOrderModal();
                };
                botEl.appendChild(btn);
            }

            box.appendChild(botEl);
            box.scrollTop = box.scrollHeight;
        } catch (err) {
            typingEl.querySelector('.ai-msg-bubble').textContent = '{{ $locale === "km" ? "មានបញ្ហាក្នុងការតភ្ជាប់ សូមព្យាយាមម្តងទៀត។" : "Connection error, please try again." }}';
        }
    };
        window.toggleHeaderCatMenu = function (e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('searchCatMenu');
            const btn = document.getElementById('searchCatBtn');
            if (!menu || !btn) return;
            const isOpen = menu.style.display === 'block';
            menu.style.display = isOpen ? 'none' : 'block';
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            btn.classList.toggle('is-open', !isOpen);
        };

        window.selectHeaderCategory = function (value, optBtn) {
            const input = document.getElementById('searchCategoryInput');
            const label = document.getElementById('searchCatLabel');
            const menu = document.getElementById('searchCatMenu');
            const btn = document.getElementById('searchCatBtn');
            if (input) input.value = value;
            if (label && optBtn) {
                const span = optBtn.querySelector('span');
                if (span) label.textContent = span.textContent;
            }
            document.querySelectorAll('#searchCatMenu .search-cat-option').forEach(el => {
                el.classList.toggle('is-active', el === optBtn);
            });
            if (menu) menu.style.display = 'none';
            if (btn) {
                btn.setAttribute('aria-expanded', 'false');
                btn.classList.remove('is-open');
            }
        };

        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('headerCatDropdown');
            const menu = document.getElementById('searchCatMenu');
            const btn = document.getElementById('searchCatBtn');
            if (wrap && menu && !wrap.contains(e.target)) {
                menu.style.display = 'none';
                if (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                    btn.classList.remove('is-open');
                }
            }
        });
    </script>
</body>
</html>


