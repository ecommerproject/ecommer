@extends('store.layouts.app')

@section('title', $translations['meta']['title'])

@section('content')
    <div class="container page-layout">
        <aside class="sidebar sidebar-left" aria-label="{{ $translations['sidebar']['categories'] }}">
            <!-- 2. Editorial Showcase Card -->
            <section class="sidebar-card curated-pick-card" id="dailyDealWidget" onclick="if(this.dataset.url) window.location.href=this.dataset.url;" data-url="{{ $initialDeal['url'] ?? '#' }}">
                <style>
                    .curated-pick-card {
                        padding: 12px;
                        border: 1px solid rgba(16, 41, 31, 0.08);
                        background: #ffffff;
                        border-radius: 20px;
                        cursor: pointer;
                        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
                    }
                    .curated-pick-card:hover {
                        transform: translateY(-2px);
                        border-color: rgba(201, 156, 77, 0.45);
                        box-shadow: 0 14px 30px rgba(16, 41, 31, 0.08);
                    }
                    .curated-media-wrap {
                        position: relative;
                        width: 100%;
                        height: 175px;
                        border-radius: 14px;
                        overflow: hidden;
                        background: #f3f6f4;
                        margin-bottom: 12px;
                    }
                    .curated-media-img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        display: block;
                        transition: transform 0.45s ease;
                    }
                    .curated-pick-card:hover .curated-media-img {
                        transform: scale(1.05);
                    }
                    .curated-media-gradient {
                        position: absolute;
                        inset: 0;
                        background: linear-gradient(180deg, rgba(16, 41, 31, 0.18) 0%, rgba(16, 41, 31, 0) 45%, rgba(16, 41, 31, 0.12) 100%);
                        pointer-events: none;
                    }
                    .curated-float-tag {
                        position: absolute;
                        top: 10px;
                        left: 12px;
                        display: inline-flex;
                        align-items: center;
                        gap: 5px;
                        background: transparent;
                        color: #ffffff;
                        font-size: 0.75rem;
                        font-weight: 700;
                        letter-spacing: 0.02em;
                        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
                    }
                    .curated-float-tag svg {
                        color: #e5b35a;
                        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.45));
                    }
                    .curated-float-rating {
                        position: absolute;
                        top: 10px;
                        right: 12px;
                        display: inline-flex;
                        align-items: center;
                        gap: 4px;
                        background: transparent;
                        color: #ffffff;
                        font-size: 0.75rem;
                        font-weight: 700;
                        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);
                    }
                    .curated-float-rating svg {
                        color: #e5b35a;
                        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.45));
                    }
                    .curated-body {
                        padding: 2px 4px 4px;
                    }
                    .curated-title {
                        display: -webkit-box;
                        -webkit-line-clamp: 2;
                        -webkit-box-orient: vertical;
                        overflow: hidden;
                        font-size: 0.95rem;
                        font-weight: 700;
                        line-height: 1.38;
                        color: #10291f;
                        margin: 0 0 10px;
                    }
                    .curated-footer {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 10px;
                    }
                    .curated-price-group {
                        display: flex;
                        flex-direction: column;
                    }
                    .curated-price-label {
                        font-size: 0.68rem;
                        font-weight: 600;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #6b7280;
                    }
                    .curated-price {
                        font-size: 1.12rem;
                        font-weight: 800;
                        color: #10291f;
                        letter-spacing: -0.01em;
                    }
                    .curated-arrow-btn {
                        width: 38px;
                        height: 38px;
                        border-radius: 999px;
                        border: none;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        background: #10291f;
                        color: #ffffff;
                        cursor: pointer;
                        flex-shrink: 0;
                        transition: background 0.2s ease, transform 0.2s ease;
                    }
                    .curated-pick-card:hover .curated-arrow-btn {
                        background: #c99c4d;
                        color: #10291f;
                        transform: translateX(2px);
                    }
                </style>

                <div class="curated-media-wrap" id="dealProductLink">
                    <img src="{{ $initialDeal['image'] ?? ($storeSettings['deal_image'] ?? '') }}" alt="{{ $initialDeal['name'] ?? 'Featured Product' }}" class="curated-media-img" id="dealProductImg">
                    <div class="curated-media-gradient"></div>
                    <span class="curated-float-tag">
                        <svg viewBox="0 0 24 24" width="11" height="11" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>{{ $locale === 'km' ? 'ជម្រើសពិសេស' : "Editor's Pick" }}</span>
                    </span>
                    <span class="curated-float-rating">
                        <svg viewBox="0 0 24 24" width="11" height="11" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        4.9
                    </span>
                </div>

                <div class="curated-body">
                    <h3 class="curated-title" id="dealProductTitle">{{ $initialDeal['name'] ?? '' }}</h3>
                    <div class="curated-footer">
                        <div class="curated-price-group">
                            <span class="curated-price-label">{{ $locale === 'km' ? 'តម្លៃ' : 'Price' }}</span>
                            <strong class="curated-price" id="dealProductPrice">${{ number_format((float)($initialDeal['price'] ?? 0), 2) }}</strong>
                        </div>
                        <button type="button" class="curated-arrow-btn" id="dealQuickBuyBtn" aria-label="View Product">
                            <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                    </div>
                </div>
            </section>

            <!-- 3. Why Shop With Us Card -->
            <section class="sidebar-card why-us-card">
                <h2 class="sidebar-heading">{{ $translations['sidebar']['why_us'] }}</h2>
                <div class="sidebar-benefit-list">
                    <div class="sidebar-benefit">
                        <span class="benefit-icon-disk emerald-bg">
                            <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        </span>


                        <div>
                            <strong>{{ $translations['sidebar']['quality'] }}</strong>
                            <small>{{ $translations['sidebar']['quality_description'] }}</small>
                        </div>
                    </div>
                    <div class="sidebar-benefit">
                        <span class="benefit-icon-disk gold-bg">
                            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        </span>


                        <div>
                            <strong>{{ $translations['sidebar']['delivery'] }}</strong>
                            <small>{{ $translations['sidebar']['delivery_description'] }}</small>
                        </div>
                    </div>
                    <div class="sidebar-benefit">
                        <span class="benefit-icon-disk teal-bg">
                            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        </span>


                        <div>
                            <strong>{{ $translations['sidebar']['friendly_service'] }}</strong>
                            <small>{{ $translations['sidebar']['friendly_service_description'] }}</small>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. Category Spotlight Card -->
            <section class="sidebar-card category-spotlight">
                <img src="{{ $storeSettings['spotlight_image'] ?? 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $storeSettings['spotlight_title_km'] ?? $translations['sidebar']['spotlight_alt'] }}" loading="lazy">
                <div class="spotlight-overlay">
                    <span class="spotlight-tag">
                        <svg viewBox="0 0 24 24" width="10" height="10" fill="currentColor" style="display:inline-block; vertical-align:-1px; margin-right:3px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                        {{ $locale === 'km' ? ($storeSettings['spotlight_tag_km'] ?? 'ជម្រើសពេញនិយម') : 'STORE SPOTLIGHT' }}
                    </span>
                    <small>{{ $storeSettings['spotlight_caption_km'] ?? $translations['sidebar']['spotlight_caption'] }}</small>
                    <strong>{{ $storeSettings['spotlight_title_km'] ?? $translations['sidebar']['spotlight_title'] }}</strong>
                    <a href="{{ $storeSettings['spotlight_link'] ?? '#featured' }}" class="spotlight-btn">{{ $translations['sidebar']['spotlight_link'] }} <span>→</span></a>
                </div>
            </section>
        </aside>

        <div class="store-content">
            <!-- Multi-Slide Interactive Hero Carousel (Upgraded Luxury Design) -->
            <style>
                .hero-copy h1 {
                    font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif;
                    font-weight: 800;
                    letter-spacing: -0.03em;
                    line-height: 1.08;
                    color: #10291f;
                }
                .hero-copy h1 .hero-accent-italic {
                    font-family: 'Playfair Display', Georgia, serif;
                    font-style: italic;
                    font-weight: 700;
                    letter-spacing: -0.01em;
                    background: linear-gradient(120deg, #173e2c 0%, #c99c4d 100%);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                    padding-right: 4px;
                }
            </style>
            <section class="hero-carousel-wrapper" id="homeHeroCarousel" aria-label="Featured Collections">
                <div class="hero-ambient-orb orb-1"></div>
                <div class="hero-ambient-orb orb-2"></div>
                <div class="hero-slides-track">
                    <!-- Slide 1 -->
                    <div class="hero-slide active" data-slide="0">
                        <div class="hero-copy">
                            <h1>{!! $translations['hero']['title'] !!}</h1>
                            <p>{{ $translations['hero']['description'] }}</p>
                            <div class="hero-actions-row">
                                <a class="hero-cta-pill" href="{{ route('store.products') }}">
                                    <span>{{ $locale === 'km' ? 'ទស្សនាទំនិញទាំងអស់' : 'Explore Collection' }}</span>
                                    <span class="hero-cta-circle" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                    </span>
                                </a>
                                <a class="hero-text-link" href="{{ route('store.deals') }}">
                                    <span>{{ $locale === 'km' ? 'មើលប្រូម៉ូសិនពិសេស' : 'Special Offers' }}</span>
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </a>
                            </div>
                        </div>
                        <div class="hero-image-wrap">
                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=85" alt="{{ $translations['hero']['alt'] }}" class="hero-main-img">
                            <div class="hero-glass-badge">
                                <span class="badge-icon-box gold">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
                                </span>
        
    
                                <div class="badge-text-box">
                                    <strong>{{ $translations['hero']['note_title'] }}</strong>
                                    <small>{{ $translations['hero']['note_description'] }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="hero-slide" data-slide="1">
                        <div class="hero-copy">
                            <h1>{!! $locale === 'km' ? 'ឧបករណ៍បច្ចេកវិទ្យាឆ្លាតវៃ' : 'Next-Gen Sound &amp;<br><span class="hero-accent-italic">Smart Gear</span>' !!}</h1>
                            <p>{{ $locale === 'km' ? 'បញ្ចុះតម្លៃរហូតដល់ 35% លើកាសស្ដាប់ត្រចៀក និងនាឡិកាដៃឆ្លាតវៃ។' : 'Enjoy up to 35% discount on high-fidelity wireless audio & lifestyle watches.' }}</p>
                            <div class="hero-actions-row">
                                <a class="hero-cta-pill" href="{{ route('store.products', ['category' => 'electronics']) }}">
                                    <span>{{ $locale === 'km' ? 'ស្វែងរកឧបករណ៍' : 'Explore Gadgets' }}</span>
                                    <span class="hero-cta-circle" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                    </span>
                                </a>
                                <a class="hero-text-link" href="{{ route('store.deals') }}">
                                    <span>{{ $locale === 'km' ? 'បញ្ចុះតម្លៃរហូតដល់ 35%' : 'Up to 35% Off' }}</span>
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </a>
                            </div>
                        </div>
                        <div class="hero-image-wrap">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=85" alt="Smart Tech" class="hero-main-img">
                            <div class="hero-glass-badge">
                                <span class="badge-icon-box blue">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                                </span>
        
    
                                <div class="badge-text-box">
                                    <strong>Premium Audio</strong>
                                    <small>{{ $locale === 'km' ? 'សំឡេងច្បាស់ & គ្មានខ្សែ' : 'Noise-canceling & wireless' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="hero-slide" data-slide="2">
                        <div class="hero-copy">
                            <h1>{!! $locale === 'km' ? 'កាបូបស្ពាយរចនាយ៉ាងប្រណីត' : 'Everyday Backpacks<br><span class="hero-accent-italic">&amp; Wear</span>' !!}</h1>
                            <p>{{ $locale === 'km' ? 'ទម្ងន់ស្រាល ធន់មិនជ្រាបទឹក សាកសមសម្រាប់ការធ្វើដំណើរ និងធ្វើការ។' : 'Water-resistant, lightweight ergonomics crafted for work, travel and daily life.' }}</p>
                            <div class="hero-actions-row">
                                <a class="hero-cta-pill" href="{{ route('store.products', ['category' => 'fashion']) }}">
                                    <span>{{ $locale === 'km' ? 'មើលម៉ូដថ្មីៗ' : 'View Collection' }}</span>
                                    <span class="hero-cta-circle" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                    </span>
                                </a>
                                <a class="hero-text-link" href="{{ route('store.products') }}">
                                    <span>{{ $locale === 'km' ? 'ដឹកជញ្ជូនឥតគិតថ្លៃ' : 'Free Delivery & Pickup' }}</span>
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </a>
                            </div>
                        </div>
                        <div class="hero-image-wrap">
                            <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1200&q=85" alt="Fashion Bags" class="hero-main-img">
                            <div class="hero-glass-badge">
                                <span class="badge-icon-box gold">
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                </span>
        
    
                                <div class="badge-text-box">
                                    <strong>Rated 4.9 / 5</strong>
                                    <small>{{ $locale === 'km' ? 'អតិថិជនជាង 1,200+ ពេញចិត្ត' : '1,200+ verified buyers' }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Unified Hero Controls Dock -->
                <div class="hero-controls-dock" aria-label="Carousel navigation">
                    <button type="button" class="hero-dock-arrow prev" onclick="changeHeroSlide(-1)" aria-label="Previous slide" title="Previous">
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    </button>
                    <div class="hero-pagination-dots" id="heroPaginationDots">
                        <button type="button" class="hero-dot active" onclick="goToHeroSlide(0)" aria-label="Slide 1"></button>
                        <button type="button" class="hero-dot" onclick="goToHeroSlide(1)" aria-label="Slide 2"></button>
                        <button type="button" class="hero-dot" onclick="goToHeroSlide(2)" aria-label="Slide 3"></button>
                    </div>
                    <button type="button" class="hero-dock-arrow next" onclick="changeHeroSlide(1)" aria-label="Next slide" title="Next">
                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                    <span class="hero-slide-counter" id="heroSlideCounter">01 / 03</span>
                </div>
            </section>

            <!-- Modern 4-Card Trust Benefit Strip -->
            <section class="benefit-strip-v2" id="why-us" aria-label="{{ $translations['benefits']['label'] }}">
                <div class="benefit-card-v2">
                    <div class="benefit-icon-bubble green">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>

                    </div>
                    <div class="benefit-text">
                        <strong>{{ $translations['benefits']['free_shipping'] }}</strong>
                        <small>{{ $translations['benefits']['free_shipping_description'] }}</small>
                    </div>
                </div>
                <div class="benefit-card-v2">
                    <div class="benefit-icon-bubble gold">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>
                    </div>
                    <div class="benefit-text">
                        <strong>{{ $translations['benefits']['quality'] }}</strong>
                        <small>{{ $translations['benefits']['quality_description'] }}</small>
                    </div>
                </div>
                <div class="benefit-card-v2">
                    <div class="benefit-icon-bubble blue">
                        <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                    </div>
                    <div class="benefit-text">
                        <strong>{{ $translations['benefits']['returns'] }}</strong>
                        <small>{{ $translations['benefits']['returns_description'] }}</small>
                    </div>
                </div>
                <div class="benefit-card-v2">
                    <div class="benefit-icon-bubble teal">
                        <svg viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                    </div>
                    <div class="benefit-text">
                        <strong>{{ $locale === 'km' ? 'ទូទាត់រហ័ស & សុវត្ថិភាព' : 'Fast & Secure Checkout' }}</strong>
                        <small>{{ $locale === 'km' ? 'គាំទ្រ KHQR Bakong, កាត និង COD' : 'Bakong KHQR, Cards & COD' }}</small>
                    </div>
                </div>
            </section>

            <section class="product-section" id="featured">
                <style>
                    #featured .product-section-header {
                        display: flex;
                        align-items: flex-end;
                        justify-content: space-between;
                        flex-wrap: wrap;
                        gap: 16px;
                        margin-bottom: 22px;
                    }
                    #featured .section-title-wrap {
                        display: flex;
                        flex-direction: column;
                        align-items: flex-start;
                        gap: 4px;
                        background: transparent !important;
                        border: none !important;
                        padding: 0 !important;
                        box-shadow: none !important;
                    }
                    #featured .section-title-wrap .section-kicker {
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
                        font-size: 0.72rem;
                        font-weight: 700;
                        letter-spacing: 0.14em;
                        text-transform: uppercase;
                        color: #245943;
                        background: transparent !important;
                        border: none !important;
                        padding: 0 !important;
                    }
                    #featured .section-title-wrap .section-kicker svg {
                        color: #c99c4d;
                    }
                    #featured .section-title-wrap h2 {
                        margin: 0;
                        font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif;
                        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
                        font-weight: 800;
                        letter-spacing: -0.025em;
                        line-height: 1.15;
                        color: #10291f;
                    }
                    #featured .section-title-wrap h2 .heading-italic-accent {
                        font-family: 'Playfair Display', Georgia, serif;
                        font-style: italic;
                        font-weight: 700;
                        background: linear-gradient(120deg, #173e2c 0%, #c99c4d 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                        padding-right: 4px;
                    }
                    #featured .section-actions-bar {
                        display: flex;
                        align-items: center;
                        flex-wrap: wrap;
                        gap: 10px;
                    }
                    #featured .product-sort-pill,
                    #featured .wishlist-filter,
                    #featured .view-all-pill {
                        height: 40px;
                        border-radius: 999px !important;
                        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease !important;
                    }
                    #featured .product-sort-pill:hover,
                    #featured .wishlist-filter:hover,
                    #featured .view-all-pill:hover {
                        transform: translateY(-1px);
                        box-shadow: 0 6px 16px rgba(16, 41, 31, 0.08);
                    }
                </style>
                <div class="product-section-header">
                    <div class="section-title-wrap">
                        <h2>
                            @if ($locale === 'en')
                                Popular <span class="heading-italic-accent">Products</span>
                            @else
                                {{ $translations['products']['popular'] }}
                            @endif
                        </h2>
                    </div>

                    <div class="section-actions-bar">
                        <div class="product-sort product-sort-pill">
                            <span class="sort-icon-box" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                    <line x1="7" y1="12" x2="17" y2="12"></line>
                                    <line x1="10" y1="18" x2="14" y2="18"></line>
                                </svg>
                            </span>
                            <select id="product-sort" aria-label="{{ $translations['products']['sort_label'] }}">
                                <option value="featured">{{ $translations['products']['sort_featured'] }}</option>
                                <option value="price-asc">{{ $translations['products']['sort_price_low'] }}</option>
                                <option value="price-desc">{{ $translations['products']['sort_price_high'] }}</option>
                                <option value="rating">{{ $translations['products']['sort_rating'] }}</option>
                            </select>
                            <span class="sort-arrow-box" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </span>
                        </div>
                        <button class="wishlist-filter" type="button" aria-pressed="false" data-label-all="{{ $translations['products']['wishlist_all'] }}" data-label-saved="{{ $translations['products']['wishlist_saved'] }}" title="{{ $translations['products']['wishlist_all'] }}">
                            <span class="wishlist-icon-disk" aria-hidden="true">
                                <svg class="wishlist-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.8 8.8c0 5.1-8.8 10-8.8 10s-8.8-4.9-8.8-10a4.6 4.6 0 0 1 8.8-1.9 4.6 4.6 0 0 1 8.8 1.9Z"/></svg>
                            </span>
                            <span class="wishlist-filter-label">{{ $translations['products']['wishlist_all'] }}</span>
                            <span class="wishlist-count">0</span>
                        </button>
                        <a class="view-all-pill" href="{{ route('store.products') }}">
                            <span>{{ $translations['products']['view_all'] }}</span>
                            <span class="view-all-arrow" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="product-grid" id="featured-grid">
                    @foreach ($products as $index => $product)
                        @include('store.partials.product-card', ['product' => $product, 'isHidden' => $index >= 4])
                    @endforeach
                </div>
            </section>

            <style>
                .promo-banner {
                    position: relative;
                    background: #10291f !important;
                    background-image: linear-gradient(125deg, #10291f 0%, #173e2c 58%, #1f4f39 100%) !important;
                    border: 1px solid rgba(229, 179, 90, 0.3) !important;
                    border-radius: 24px !important;
                    overflow: hidden !important;
                    box-shadow: 0 18px 40px rgba(16, 41, 31, 0.16) !important;
                }
                .promo-banner::before,
                .promo-banner::after {
                    display: none !important;
                    content: none !important;
                }
                .promo-banner > div {
                    position: relative;
                    z-index: 2;
                    background: transparent !important;
                }
                .promo-banner img {
                    -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.9) 28%, black 100%);
                    mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.9) 28%, black 100%);
                }
                .promo-banner .section-kicker {
                    background: rgba(229, 179, 90, 0.16) !important;
                    color: #f3d28f !important;
                    border: 1px solid rgba(229, 179, 90, 0.35) !important;
                    font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
                    font-size: 0.7rem !important;
                    font-weight: 700 !important;
                    letter-spacing: 0.12em !important;
                    padding: 5px 12px !important;
                    border-radius: 999px !important;
                }
                .promo-banner h2 {
                    color: #ffffff !important;
                    font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif !important;
                    font-weight: 800 !important;
                    letter-spacing: -0.025em !important;
                    line-height: 1.15 !important;
                    margin-top: 12px !important;
                }
                .promo-banner h2 em,
                .promo-banner h2 span {
                    font-family: 'Playfair Display', Georgia, serif !important;
                    font-style: italic !important;
                    color: #e5b35a !important;
                }
                .promo-banner p {
                    color: rgba(255, 255, 255, 0.78) !important;
                    font-size: 0.95rem !important;
                }
                .promo-banner a {
                    display: inline-flex !important;
                    align-items: center !important;
                    gap: 8px !important;
                    margin-top: 6px;
                    padding: 11px 22px !important;
                    border-radius: 999px !important;
                    background: #e5b35a !important;
                    color: #10291f !important;
                    font-weight: 700 !important;
                    font-size: 0.88rem !important;
                    text-decoration: none !important;
                    box-shadow: 0 8px 20px rgba(229, 179, 90, 0.28) !important;
                    transition: transform 0.2s ease, background 0.2s ease !important;
                }
                .promo-banner a:hover {
                    background: #f0c574 !important;
                    transform: translateY(-2px);
                }
                .promo-banner .promo-sticker {
                    background: rgba(16, 41, 31, 0.88) !important;
                    backdrop-filter: blur(8px) !important;
                    border: 1.5px solid rgba(229, 179, 90, 0.6) !important;
                    color: #f3d28f !important;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25) !important;
                }
                .promo-banner .promo-sticker strong {
                    color: #ffffff !important;
                }
                #new-arrivals .section-heading {
                    display: flex !important;
                    align-items: flex-end !important;
                    justify-content: space-between !important;
                    flex-wrap: wrap !important;
                    gap: 16px !important;
                    margin-bottom: 22px !important;
                }
                #new-arrivals .section-heading > div {
                    display: flex;
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 4px;
                }
                #new-arrivals .section-kicker {
                    background: transparent !important;
                    border: none !important;
                    padding: 0 !important;
                    font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
                    font-size: 0.72rem !important;
                    font-weight: 700 !important;
                    letter-spacing: 0.14em !important;
                    color: #245943 !important;
                }
                #new-arrivals .section-heading h2 {
                    margin: 0 !important;
                    font-family: 'Plus Jakarta Sans', 'DM Sans', 'Kantumruy Pro', sans-serif !important;
                    font-size: clamp(1.5rem, 2.4vw, 1.95rem) !important;
                    font-weight: 800 !important;
                    letter-spacing: -0.025em !important;
                    line-height: 1.15 !important;
                    color: #10291f !important;
                }
                #new-arrivals .section-heading h2 .heading-italic-accent {
                    font-family: 'Playfair Display', Georgia, serif;
                    font-style: italic;
                    font-weight: 700;
                    background: linear-gradient(120deg, #173e2c 0%, #c99c4d 100%);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                    padding-right: 4px;
                }
            </style>
            <section class="promo-banner">
                <div>
                    <span class="section-kicker">{{ $translations['products']['promotion_kicker'] }}</span>
                    <h2>{!! $translations['products']['promotion_title'] !!}</h2>
                    <p>{{ $translations['products']['promotion_description'] }}</p>
                    <a href="{{ route('store.new-arrivals') }}">{{ $translations['products']['promotion_link'] }} <span>→</span></a>
                </div>
                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=85" alt="{{ $translations['products']['promotion_kicker'] }}" loading="lazy">
                <span class="promo-sticker">{{ $translations['products']['up_to'] }}<br><strong>25%</strong><br>{{ $translations['products']['off'] }}</span>
            </section>

            <section class="product-section new-arrivals" id="new-arrivals">
                <div class="section-heading">
                    <div>
                        <span class="section-kicker">{{ $translations['products']['new_kicker'] }}</span>
                        <h2>
                            @if ($locale === 'en')
                                New just <span class="heading-italic-accent">for you</span>
                            @else
                                {{ $translations['products']['new_title'] }}
                            @endif
                        </h2>
                    </div>
                    <a class="view-all-pill" href="{{ route('store.new-arrivals') }}">
                        <span>{{ $translations['products']['view_all'] }}</span>
                        <span class="view-all-arrow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                </div>
                <div class="product-grid">
                    @foreach ($newProducts as $product)
                        @include('store.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
            <p class="product-count" aria-live="polite" data-singular="{{ $translations['products']['product_singular'] }}" data-plural="{{ $translations['products']['product_plural'] }}"></p>
            <p class="empty-results" hidden data-empty-search="{{ $translations['products']['empty'] }}" data-empty-favorites="{{ $translations['products']['empty_favorites'] }}">{{ $translations['products']['empty'] }}</p>
        </div>

        <aside class="sidebar sidebar-right" aria-label="{{ $translations['sidebar']['trust_title'] }}">
            <!-- 1. Shop With Confidence Card -->
            <section class="sidebar-card trust-card">
                <h2 class="sidebar-heading">{{ $translations['sidebar']['trust_title'] }}</h2>
                <div class="trust-item-v2">
                    <span class="trust-icon-bubble green">
                        <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <div>
                        <strong>{{ $translations['sidebar']['safe_payment'] }}</strong>
                        <small>{{ $translations['sidebar']['safe_payment_description'] }}</small>
                    </div>
                </div>
                <div class="trust-item-v2">
                    <span class="trust-icon-bubble gold">
                        <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    </span>
                    <div>
                        <strong>{{ $translations['sidebar']['easy_returns'] }}</strong>
                        <small>{{ $translations['sidebar']['easy_returns_description'] }}</small>
                    </div>
                </div>
                <div class="trust-item-v2">
                    <span class="trust-icon-bubble teal">
                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>

                    </span>
                    <div>
                        <strong>{{ $translations['sidebar']['support'] }}</strong>
                        <small>{{ $translations['sidebar']['support_description'] }}</small>
                    </div>
                </div>
            </section>

            <!-- 2. Exclusive Voucher Coupon Card (Dynamic & Functional) -->
            <section class="sidebar-card voucher-coupon-card" id="sidebarVoucherCard">
                <div class="voucher-top-tag">
                    <svg viewBox="0 0 24 24"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M13 5v2"></path><path d="M13 17v2"></path><path d="M13 11v2"></path></svg>
                    <span>{{ $locale === 'km' ? ($storeSettings['voucher_badge_km'] ?? 'ប័ណ្ណបញ្ចុះតម្លៃពិសេស') : ($storeSettings['voucher_badge_en'] ?? 'SPECIAL VOUCHER') }}</span>
                </div>
                <h3>{{ $storeSettings['voucher_amount_text'] ?? '$20.00 OFF' }}</h3>
                <p>{{ $locale === 'km' ? ($storeSettings['voucher_desc_km'] ?? 'បញ្ចុះតម្លៃ $20 លើការទិញចាប់ពី $80 ឡើងទៅ') : ($storeSettings['voucher_desc_en'] ?? 'For orders over $80 on all categories') }}</p>
                <div class="coupon-code-box">
                    <code id="sidebarCouponCode">{{ $storeSettings['voucher_code'] ?? 'DARA20' }}</code>
                    <button type="button" class="coupon-copy-btn" onclick="copySidebarVoucher('{{ $storeSettings['voucher_code'] ?? 'DARA20' }}', this)" title="ចុចដើម្បីចម្លង">
                        <span>Copy</span>
                    </button>
                </div>
            </section>

            <!-- 3. Side Feature Banner -->
            <section class="sidebar-card side-feature">
                <div class="side-feature-img-wrap">
                    <img src="{{ $storeSettings['side_feature_image'] ?? 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $storeSettings['side_feature_title_km'] ?? $translations['sidebar']['style_alt'] }}" loading="lazy">
                    <span class="side-feature-pill">{{ $storeSettings['side_feature_pill_km'] ?? 'NEW IN' }}</span>
                </div>
                <div class="side-feature-copy">
                    <span class="section-kicker">{{ $storeSettings['side_feature_kicker_km'] ?? $translations['sidebar']['style_kicker'] }}</span>
                    <h2>{{ $storeSettings['side_feature_title_km'] ?? $translations['sidebar']['style_title'] }}</h2>
                    <a class="text-link" href="{{ $storeSettings['side_feature_link'] ?? '#featured' }}">{{ $translations['sidebar']['style_link'] }} <span>→</span></a>
                </div>
            </section>

            <!-- 5. Need Help Card (Dynamic & Interactive with Hotline + Telegram) -->
            <section class="help-card-v2">
                <div class="help-card-header">
                    <span class="help-icon-bubble">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </span>
                    <span class="help-live-dot-tag">
                        <span class="deal-pulse-dot"></span> 24/7 Support
                    </span>
                </div>
                <h2>{{ $storeSettings['help_title_km'] ?? $translations['sidebar']['need_help'] }}</h2>
                <p>{{ $storeSettings['help_desc_km'] ?? $translations['sidebar']['help_description'] }}</p>
                <div class="help-actions-row">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $storeSettings['contact_phone'] ?? '0714504547') }}" class="help-call-btn" title="ហៅទូរស័ព្ទ">
                        <span>{{ $locale === 'km' ? 'ហៅមកយើង' : 'Call us' }}</span>
                        <span>→</span>
                    </a>
                    @if (!empty($storeSettings['telegram_support']))
                        <a href="{{ $storeSettings['telegram_support'] }}" target="_blank" rel="noopener" class="help-tg-btn" title="ផ្ញើសារតាម Telegram">
                            <span>Telegram</span>
                        </a>
                    @endif
                </div>
            </section>
        </aside>
    </div>

    <!-- Home Page Interactive Script -->
    <script>
    // Hero Carousel Script
    let currentHeroSlide = 0;
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    let heroAutoTimer = null;

    function goToHeroSlide(idx) {
        if (!heroSlides.length) return;
        heroSlides.forEach(s => s.classList.remove('active'));
        heroDots.forEach(d => d.classList.remove('active'));

        currentHeroSlide = (idx + heroSlides.length) % heroSlides.length;
        heroSlides[currentHeroSlide].classList.add('active');
        if (heroDots[currentHeroSlide]) heroDots[currentHeroSlide].classList.add('active');
        const counter = document.getElementById('heroSlideCounter');
        if (counter) counter.textContent = `0${currentHeroSlide + 1} / 0${heroSlides.length}`;
    }

    function changeHeroSlide(delta) {
        goToHeroSlide(currentHeroSlide + delta);
    }

    function startHeroTimer() {
        if (heroAutoTimer) clearInterval(heroAutoTimer);
        heroAutoTimer = setInterval(() => changeHeroSlide(1), 5000);
    }

    const heroWrap = document.getElementById('homeHeroCarousel');
    if (heroWrap) {
        heroWrap.addEventListener('mouseenter', () => clearInterval(heroAutoTimer));
        heroWrap.addEventListener('mouseleave', startHeroTimer);

        // Mobile Touch Swipe Navigation
        let touchStartX = 0;
        let touchStartY = 0;
        heroWrap.addEventListener('touchstart', function(e) {
            if (e.touches && e.touches.length > 0) {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                if (heroAutoTimer) clearInterval(heroAutoTimer);
            }
        }, { passive: true });

        heroWrap.addEventListener('touchend', function(e) {
            if (e.changedTouches && e.changedTouches.length > 0) {
                const diffX = e.changedTouches[0].clientX - touchStartX;
                const diffY = e.changedTouches[0].clientY - touchStartY;
                // Check if horizontal swipe was dominant
                if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                    if (diffX < 0) {
                        changeHeroSlide(1); // Swipe left -> Next
                    } else {
                        changeHeroSlide(-1); // Swipe right -> Prev
                    }
                }
                startHeroTimer();
            }
        }, { passive: true });

        startHeroTimer();
    }

    // 30-Minute Promotional Deal Auto-Rotation System
    (function init30MinPromotionalRotation() {
        const dealProducts = @json($promotionalProducts ?? []);
        if (!dealProducts || !dealProducts.length) return;

        const timerEl = document.getElementById('dealCountdownTimer');
        const imgEl = document.getElementById('dealProductImg');
        const titleEl = document.getElementById('dealProductTitle');
        const priceEl = document.getElementById('dealProductPrice');
        const oldPriceEl = document.getElementById('dealProductOldPrice');
        const badgeEl = document.getElementById('dealDiscountBadge');
        const progressFill = document.getElementById('dealProgressFill');
        const progressText = document.getElementById('dealProgressText');
        const productLink = document.getElementById('dealProductLink');
        const actionBtn = document.getElementById('dealQuickBuyBtn');
        const previewWrap = document.querySelector('.deal-product-preview');

        const INTERVAL_MS = 30 * 60 * 1000;
        let lastRenderedIndex = -1;

        function renderDealProduct(index, animate) {
            const product = dealProducts[index % dealProducts.length];
            if (!product) return;

            if (animate && previewWrap) {
                previewWrap.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                previewWrap.style.opacity = '0.25';
                previewWrap.style.transform = 'scale(0.96)';
            }

            setTimeout(() => {
                if (imgEl) {
                    imgEl.src = product.image;
                    imgEl.alt = product.name;
                }
                if (titleEl) titleEl.textContent = product.name;
                if (priceEl) priceEl.textContent = '$' + Number(product.price).toFixed(2);
                if (oldPriceEl) {
                    if (product.old_price) {
                        oldPriceEl.textContent = '$' + Number(product.old_price).toFixed(2);
                        oldPriceEl.style.display = 'inline';
                    } else {
                        oldPriceEl.style.display = 'none';
                    }
                }
                if (badgeEl) badgeEl.textContent = product.discount_percent || '-20%';
                if (progressFill) progressFill.style.width = (product.sold_percent || 75) + '%';
                if (progressText) progressText.textContent = product.sold_text || '';

                if (productLink) {
                    productLink.dataset.url = product.url;
                    productLink.title = product.name;
                }
                if (actionBtn) {
                    actionBtn.dataset.url = product.url;
                    actionBtn.title = 'ចូលមើល ' + product.name;
                }

                if (animate && previewWrap) {
                    previewWrap.style.opacity = '1';
                    previewWrap.style.transform = 'scale(1)';
                }
            }, animate ? 200 : 0);

            lastRenderedIndex = index;
        }

        function updateTick() {
            const now = Date.now();
            const currentPeriod = Math.floor(now / INTERVAL_MS);
            const activeIndex = currentPeriod % dealProducts.length;

            if (activeIndex !== lastRenderedIndex) {
                renderDealProduct(activeIndex, lastRenderedIndex !== -1);
            }

            const msRemaining = INTERVAL_MS - (now % INTERVAL_MS);
            const totalSecRemaining = Math.max(0, Math.floor(msRemaining / 1000));
            const hours = Math.floor(totalSecRemaining / 3600);
            const minutes = Math.floor((totalSecRemaining % 3600) / 60);
            const seconds = totalSecRemaining % 60;

            const pad = (n) => String(n).padStart(2, '0');
            if (timerEl) {
                timerEl.textContent = `${pad(hours)} : ${pad(minutes)} : ${pad(seconds)}`;
            }
        }

        updateTick();
        setInterval(updateTick, 1000);
    })();
    // Sidebar Voucher One-Click Copy
    function copySidebarVoucher(code, btn) {
        navigator.clipboard.writeText(code).then(() => {
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<span>✓ Copied!</span>';
            btn.style.background = '#15803d';
            btn.style.color = '#ffffff';
            if (typeof window.showToast === 'function') {
                window.showToast('🎟 បានចម្លងកូដប័ណ្ណ ' + code + ' រួចរាល់! អាចប្រើបានពេលទូទាត់ប្រាក់');
            }
            try { sessionStorage.setItem('applied_voucher', code); } catch(e) {}
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.style.background = '';
                btn.style.color = '';
            }, 2200);
        });
    }

    // Popular Tags Quick Filtering
    document.querySelectorAll('.popular-tag-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            const mainCatBtn = document.querySelector(`.category-link[data-category="${filter}"]`);
            if (mainCatBtn) {
                mainCatBtn.click();
            } else {
                const catalogFilterBtn = document.querySelector(`[data-catalog-category="${filter}"]`);
                if (catalogFilterBtn) catalogFilterBtn.click();
            }
            
            const featuredSection = document.getElementById('featured');
            if (featuredSection) {
                featuredSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // VIP Club Newsletter & Voucher Claim
    function handleVipNewsletter(event) {
        event.preventDefault();
        const form = event.target;
        const input = document.getElementById('vipEmailInput');
        const btn = document.getElementById('vipSubmitBtn');
        if (!input || !input.value) return;

        btn.disabled = true;
        btn.querySelector('.btn-text').style.display = 'none';
        btn.querySelector('.btn-spinner').style.display = 'inline-flex';

        fetch('{{ route('newsletter.subscribe') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]')?.value
            },
            body: JSON.stringify({ email: input.value.trim() })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success || data.message) {
                const formCard = document.getElementById('vipFormCard');
                const unlockedCard = document.getElementById('vipUnlockedCard');
                if (formCard && unlockedCard) {
                    formCard.style.display = 'none';
                    unlockedCard.style.display = 'flex';
                }
                if (typeof window.showToast === 'function') {
                    window.showToast(data.message || 'ដោះសោប័ណ្ណបញ្ចុះតម្លៃ $15 បានជោគជ័យ!');
                }
            }
        })
        .catch(err => {
            console.error(err);
            if (typeof window.showToast === 'function') {
                window.showToast('សូមពិនិត្យអ៊ីមែលរបស់អ្នកឡើងវិញ');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.querySelector('.btn-text').style.display = 'inline-flex';
            btn.querySelector('.btn-spinner').style.display = 'none';
        });
    }

    function copyVipCoupon(code, btn) {
        navigator.clipboard.writeText(code).then(() => {
            const originalHtml = btn.innerHTML;
            btn.classList.add('copied');
            if (typeof window.showToast === 'function') {
                window.showToast('បានចម្លងកូដ ' + code + ' រួចរាល់! ✓');
            }
            setTimeout(() => {
                btn.classList.remove('copied');
            }, 2200);
        });
    }
    </script>
@endsection
