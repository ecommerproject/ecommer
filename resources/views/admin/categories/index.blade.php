@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
<div class="admin-categories-view">
    <!-- Header with Action Buttons -->
    <div class="admin-page-heading">
        <div class="heading-content">
            <h1>Categories <span style="font-size: 16px; font-weight: 600; color: var(--food-muted); vertical-align: middle;">({{ $categories->count() }} departments)</span></h1>
            <p>Manage product classifications, monitor inventory distribution, and organize store departments.</p>
        </div>
        <div class="heading-actions">
            <a href="{{ route('admin.categories.export') }}" class="admin-export-button" title="Export categories distribution as UTF-8 CSV">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Export CSV</span>
            </a>
            <a class="admin-primary-button" href="{{ route('admin.products.create') }}">
                <span class="btn-plus">＋</span>
                <span>Add Product</span>
            </a>
        </div>
    </div>

    <!-- Category Stats Overview Cards -->
    <div class="categories-stats-grid">
        <div class="stat-pill-card">
            <div class="stat-pill-info">
                <span class="stat-pill-label">Total Categories</span>
                <span class="stat-pill-num">{{ $stats['total_categories'] }}</span>
            </div>
        </div>

        <div class="stat-pill-card">
            <div class="stat-pill-info">
                <span class="stat-pill-label">Total Items</span>
                <span class="stat-pill-num">{{ $stats['total_products'] }}</span>
            </div>
        </div>

        <div class="stat-pill-card">
            <div class="stat-pill-info">
                <span class="stat-pill-label">Live In Store</span>
                <span class="stat-pill-num">{{ $stats['active_products'] }}</span>
            </div>
        </div>

        <div class="stat-pill-card">
            <div class="stat-pill-info">
                <span class="stat-pill-label">Top Department</span>
                <span class="stat-pill-num text-muted" style="font-size: 15px; margin-top: 4px; font-weight: 700; color: var(--food-ink);">{{ $stats['top_category'] }}</span>
            </div>
        </div>
    </div>

    <!-- Live Category Search & Filter Bar -->
    <div class="category-search-filter">
        <div class="cat-search-box" style="flex: 1;">
            <svg class="search-field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="search" id="categorySearchInput" placeholder="Filter categories or departments in real-time..." oninput="filterCategories()">
        </div>
    </div>

    <!-- Category Cards Showcase Grid -->
    <div class="category-cards-grid" id="categoryCardsGrid">
        @foreach ($categories as $cat)
            <div class="category-card" id="catCard-{{ $cat['key'] }}" data-name="{{ strtolower($cat['name_en'].' '.$cat['name_km']) }}">
                <div class="category-card-top">
                    <div class="category-header-titles">
                        <h3 class="cat-name-en">{{ $cat['name_en'] }}</h3>
                        <span class="cat-name-km">{{ $cat['name_km'] }}</span>
                    </div>
                    <span class="cat-count-pill" style="background: {{ $cat['bg'] }}; color: {{ $cat['color'] }};">
                        {{ $cat['total_products'] }} {{ Str::plural('item', $cat['total_products']) }}
                    </span>
                </div>

                <p class="category-desc">{{ $cat['description_en'] }}</p>

                <!-- Metric mini cards -->
                <div class="category-metrics-mini">
                    <div class="mini-metric">
                        <span class="mini-label">Active / Live</span>
                        <strong class="mini-val text-success" style="display: flex; align-items: center; gap: 4px;">
                            <span>{{ $cat['active_products'] }}</span>
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                        </strong>
                    </div>
                    <div class="mini-metric">
                        <span class="mini-label">Price Range</span>
                        <strong class="mini-val">${{ number_format($cat['min_price'], 2) }} – ${{ number_format($cat['max_price'], 2) }}</strong>
                    </div>
                    <div class="mini-metric">
                        <span class="mini-label">Avg Rating</span>
                        <strong class="mini-val text-amber">★ {{ number_format($cat['avg_rating'], 1) }}</strong>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="category-card-actions">
                    <a href="{{ route('admin.products.index', ['category' => $cat['key']]) }}" class="cat-btn-browse">
                        <span>Browse Products ({{ $cat['total_products'] }})</span>
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                    <div class="cat-action-group-right">
                        <a href="{{ route('admin.products.create', ['category' => $cat['key']]) }}" class="cat-btn-add" title="Add new product to {{ $cat['name_en'] }}">
                            <span>＋ Add Item</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Quick Overview Table Section -->
    <section class="admin-panel admin-categories-table-panel">
        <div class="table-panel-header">
            <div>
                <h3>All Store Categories Summary</h3>
                <p>Quick tabular view of catalog distribution across departments.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="admin-secondary-button">View All Products →</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table modern-products-table" id="categoriesSummaryTable">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Khmer Name</th>
                        <th>Total Items</th>
                        <th>Share</th>
                        <th>Live In Store</th>
                        <th>Draft / Hidden</th>
                        <th>Avg Rating</th>
                        <th>Price Range</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $cat)
                        <tr class="cat-table-row" data-name="{{ strtolower($cat['name_en'].' '.$cat['name_km']) }}">
                            <td>
                                <div class="admin-cat-cell" style="display: flex; align-items: center; gap: 8px;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $cat['color'] }}; display: inline-block;"></span>
                                    <span class="category-tag category-{{ $cat['key'] }}">
                                        {{ $cat['name_en'] }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="cat-name-km">{{ $cat['name_km'] }}</span>
                            </td>
                            <td>
                                <strong>{{ $cat['total_products'] }}</strong>
                            </td>
                            <td>
                                <span style="font-weight: 700; color: {{ $cat['color'] }}; font-size: 11.5px;">{{ $cat['percentage'] }}%</span>
                            </td>
                            <td>
                                <span class="status-toggle-pill is-active" style="cursor: default;">
                                    <span class="status-dot"></span>
                                    <span>{{ $cat['active_products'] }} Live</span>
                                </span>
                            </td>
                            <td>
                                <span class="status-toggle-pill is-hidden" style="cursor: default;">
                                    <span class="status-dot"></span>
                                    <span>{{ $cat['hidden_products'] }} Hidden</span>
                                </span>
                            </td>
                            <td>
                                <div class="rating-cell">
                                    <span class="star-icon">★</span>
                                    <span class="rating-num">{{ number_format($cat['avg_rating'], 1) }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="price-current">${{ number_format($cat['min_price'], 2) }} – ${{ number_format($cat['max_price'], 2) }}</span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                    <a href="{{ route('admin.products.index', ['category' => $cat['key']]) }}" class="action-btn-edit" title="Manage products in {{ $cat['name_en'] }}">
                                        <span>Manage</span>
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                    <a href="{{ route('store.products', ['category' => $cat['key']]) }}" target="_blank" class="action-btn-store" title="View {{ $cat['name_en'] }} on Storefront ↗">
                                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                            <polyline points="15 3 21 3 21 9"></polyline>
                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- Image Lightbox Modal -->
<div id="imageLightboxModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.75); backdrop-filter: blur(4px); z-index: 10000; align-items: center; justify-content: center; cursor: pointer;" onclick="closeImageLightbox()">
    <div style="background: #ffffff; border-radius: 16px; padding: 16px; max-width: 480px; width: 90%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.3); position: relative;" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt="Product" style="width: 100%; height: 320px; object-fit: cover; border-radius: 12px; background: #f3f4f6;">
        <h4 id="lightboxTitle" style="margin: 12px 0 4px; font-size: 15px; font-weight: 700; color: var(--food-ink);"></h4>
        <button type="button" onclick="closeImageLightbox()" style="margin-top: 10px; background: var(--food-primary); color: #fff; border: none; padding: 7px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">Close Preview</button>
    </div>
</div>

<script>
// 1. Focus & Highlight Category Card from Distribution Bar or Legend
function focusCategoryCard(key) {
    const card = document.getElementById('catCard-' + key);
    if (!card) return;

    // Remove previous highlights
    document.querySelectorAll('.category-card').forEach(c => c.classList.remove('is-highlighted'));
    
    // Add highlight class
    card.classList.add('is-highlighted');

    // Smooth scroll to card
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // Auto remove highlight after 3.5 seconds
    setTimeout(() => {
        card.classList.remove('is-highlighted');
    }, 3500);
}

// 2. Client-side Real-time Category Search
function filterCategories() {
    const query = document.getElementById('categorySearchInput').value.toLowerCase().trim();
    
    // Filter Category Cards
    document.querySelectorAll('.category-card').forEach(card => {
        const name = card.getAttribute('data-name') || '';
        card.style.display = (query === '' || name.includes(query)) ? 'flex' : 'none';
    });

    // Filter Table Rows
    document.querySelectorAll('.cat-table-row').forEach(row => {
        const name = row.getAttribute('data-name') || '';
        row.style.display = (query === '' || name.includes(query)) ? '' : 'none';
    });
}

function resetCategoryFilter() {
    document.getElementById('categorySearchInput').value = '';
    filterCategories();
}

// 3. Image Lightbox
function previewImage(src, title) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxTitle').textContent = title;
    const modal = document.getElementById('imageLightboxModal');
    modal.style.display = 'flex';
}

function closeImageLightbox() {
    document.getElementById('imageLightboxModal').style.display = 'none';
}
</script>

<style>
/* Clean SaaS Categories Polish */
.categories-stats-grid .stat-pill-card,
.category-search-filter,
.category-card,
.admin-categories-table-panel {
    border-radius: 16px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03) !important;
}
.category-cards-grid {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 18px !important;
}
@media (max-width: 1180px) {
    .category-cards-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
}
@media (max-width: 720px) {
    .category-cards-grid {
        grid-template-columns: 1fr !important;
    }
}
.categories-stats-grid .stat-pill-num {
    color: #0f172a !important;
}
.category-card {
    padding: 20px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    gap: 14px !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease !important;
}
.category-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06) !important;
    border-color: #cbd5e1 !important;
}
.category-desc {
    margin: 0 !important;
    font-size: 12.5px !important;
    line-height: 1.55 !important;
    color: #64748b !important;
}
.category-metrics-mini {
    border-radius: 12px !important;
    background: #f8fafc !important;
    border: 1px solid #eef2f6 !important;
    padding: 12px 14px !important;
}
</style>
@endsection
