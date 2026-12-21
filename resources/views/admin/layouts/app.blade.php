<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#245943">
    <title>@yield('title', 'Dashboard') | Collection Trend Store Management</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">

    <style>
        /* ========================================================
           COLLECTION TREND FOREST GREEN & GOLD ADMIN THEME
           ======================================================== */
        :root {
            --food-primary: #245943;
            --food-primary-hover: #173E2C;
            --food-primary-soft: #EDF5ED;
            --food-primary-border: #D2E3D5;
            --food-accent: #D8A962;
            --food-canvas: #F7F8F5;
            --food-border: #E8ECE8;
        }

        body.food-admin-body {
            background: #F7F8F5 !important;
        }

        .food-sidebar {
            width: 256px !important;
            background: linear-gradient(180deg, #173E2C 0%, #10291F 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 4px 0 24px rgba(16, 41, 31, 0.16) !important;
            padding: 18px 14px 20px !important;
            display: flex !important;
            flex-direction: column !important;
            z-index: 50 !important;
        }

        .food-main-wrapper {
            margin-left: 256px !important;
            max-width: calc(100vw - 256px) !important;
            background: #F7F8F5 !important;
        }

        /* Brand Header */
        .food-brand {
            display: flex !important;
            align-items: center !important;
            gap: 11px !important;
            padding: 4px 6px 16px !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            margin-bottom: 14px !important;
            text-decoration: none !important;
        }

        .food-brand-logo-wrap {
            width: 38px !important;
            height: 38px !important;
            border-radius: 11px !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(216, 169, 98, 0.4) !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
        }

        .food-brand-logo-wrap svg {
            width: 36px !important;
            height: 36px !important;
            display: block !important;
        }

        .food-brand-text {
            display: flex !important;
            flex-direction: column !important;
            line-height: 1.12 !important;
        }

        .food-brand-title {
            font-size: 18.5px !important;
            font-weight: 800 !important;
            letter-spacing: -0.45px !important;
            font-family: 'DM Sans', 'Plus Jakarta Sans', sans-serif !important;
            color: #ffffff !important;
        }

        .brand-dark {
            color: #ffffff !important;
        }

        .brand-orange {
            color: #D8A962 !important;
            margin-left: 2px !important;
        }

        .food-brand-sub {
            display: block !important;
            font-size: 9.5px !important;
            font-weight: 700 !important;
            letter-spacing: 1.8px !important;
            text-transform: uppercase !important;
            color: rgba(226, 196, 130, 0.85) !important;
            margin-top: 3px !important;
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
        }

        .brand-sub-dot {
            display: none !important;
        }

        /* Section Group Labels */
        .sidebar-group-label {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: rgba(213, 224, 216, 0.55);
            padding: 14px 12px 6px;
        }

        /* Nav Menu Items */
        .food-nav {
            display: flex !important;
            flex-direction: column !important;
            gap: 3px !important;
            margin-bottom: auto !important;
        }

        .food-nav a.nav-item-link {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            padding: 9px 12px !important;
            border-radius: 10px !important;
            color: #E2EBE5 !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: all 0.18s ease !important;
        }

        .food-nav a.nav-item-link .nav-left {
            display: inline-flex;
            align-items: center;
            gap: 11px;
        }

        .food-nav a.nav-item-link .nav-icon {
            width: 28px !important;
            height: 28px !important;
            border-radius: 8px !important;
            background: rgba(255, 255, 255, 0.06) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: rgba(226, 235, 229, 0.9) !important;
            transition: all 0.18s ease !important;
            flex-shrink: 0 !important;
        }

        .food-nav a.nav-item-link .nav-icon svg {
            width: 17px !important;
            height: 17px !important;
            stroke-width: 1.85 !important;
            stroke-linecap: round !important;
            stroke-linejoin: round !important;
        }

        .food-nav a.nav-item-link:hover {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
            transform: none !important;
        }

        .food-nav a.nav-item-link:hover .nav-icon {
            background: rgba(216, 169, 98, 0.18) !important;
            color: #E2C482 !important;
            transform: none !important;
        }

        /* Active Highlight: Soft Sage Pill matching Storefront */
        .food-nav a.nav-item-link.active {
            background: #EDF5ED !important;
            color: #10291F !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14) !important;
        }

        .food-nav a.nav-item-link.active .nav-icon {
            background: rgba(36, 89, 67, 0.12) !important;
            color: #173E2C !important;
        }

        .nav-chevron {
            opacity: 0.7;
            flex-shrink: 0;
        }

        /* Submenu tree with vertical line + gold dot */
        .sidebar-submenu {
            position: relative;
            margin: 4px 0 6px 21px;
            padding-left: 16px;
            border-left: 1.5px solid rgba(255, 255, 255, 0.18);
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-submenu a {
            position: relative;
            display: block;
            padding: 6px 8px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            color: rgba(226, 235, 229, 0.85);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sidebar-submenu a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        .sidebar-submenu a.is-sub-active {
            color: #E2C482;
            font-weight: 700;
        }

        .sidebar-submenu a.is-sub-active::before {
            content: "";
            position: absolute;
            left: -20px;
            top: 50%;
            transform: translateY(-50%);
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #D8A962;
            box-shadow: 0 0 0 3px rgba(216, 169, 98, 0.25);
        }

        .sidebar-clean-footer {
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .sidebar-footer-link,
        .sidebar-footer-logout {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 8px 12px;
            border-radius: 9px;
            border: none;
            background: transparent;
            color: rgba(226, 235, 229, 0.85);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .sidebar-footer-link:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }
        .sidebar-footer-logout {
            color: #FCA5A5;
        }
        .sidebar-footer-logout:hover {
            background: rgba(239, 68, 68, 0.15);
            color: #FECACA;
        }

        /* Topbar & Controls Storefront-Matched Polish */
        .food-topbar {
            background: #ffffff !important;
            border-bottom: 1px solid #E8ECE8 !important;
        }
        .food-search-box {
            border-radius: 999px !important;
            background: #F7F8F5 !important;
            border: 1px solid #E8ECE8 !important;
        }
        .admin-primary-button {
            background: #245943 !important;
            border-color: #245943 !important;
            border-radius: 10px !important;
            box-shadow: 0 4px 12px rgba(36, 89, 67, 0.22) !important;
        }
        .admin-primary-button:hover {
            background: #173E2C !important;
        }
        .pro-dropdown-menu {
            border-radius: 14px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 16px 40px -8px rgba(15, 23, 42, 0.14) !important;
            overflow: hidden;
        }
        .pro-dropdown-link {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 9px 12px !important;
            border-radius: 9px !important;
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            cursor: pointer;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #334155 !important;
        }
        .pro-dropdown-link:hover {
            background: #EDF5ED !important;
            color: #10291F !important;
        }
        .pro-dropdown-link.danger {
            color: #dc2626 !important;
        }
        .pro-dropdown-link.danger:hover {
            background: #fef2f2 !important;
        }
    </style>
</head>
<body class="food-admin-body {{ request()->routeIs('admin.dashboard') ? 'is-dashboard-view' : '' }}">
    @php($isAdmin = auth()->user()?->is_admin ?? false)

    <!-- Sidebar -->
    <aside class="food-sidebar">
        <!-- Brand Logo matched with Collection Trend -->
        <a class="food-brand" href="{{ route('admin.dashboard') }}" title="Collection Trend Admin">
            <span class="food-brand-logo-wrap" aria-hidden="true">
                <svg viewBox="0 0 36 36" width="36" height="36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.5 14V11.5C12.5 8.46243 14.9624 6 18 6C21.0376 6 23.5 8.46243 23.5 11.5V14" stroke="#E2C482" stroke-width="2" stroke-linecap="round"/>
                    <path d="M9.5 14H26.5L25.3 26.5C25.1 28.2 23.7 29.5 22 29.5H14C12.3 29.5 10.9 28.2 10.7 26.5L9.5 14Z" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M14.5 19.5L17.2 22.2L22 17.4" stroke="#E2C482" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <div class="food-brand-text">
                <div class="food-brand-title"><span class="brand-dark">Collection</span><span class="brand-orange">Trend</span></div>
                <span class="food-brand-sub">
                    <span class="brand-sub-dot"></span>
                    <span>Admin Panel</span>
                </span>
            </div>
        </a>

        <!-- Main Navigation Links (Sellzy Style) -->
        <nav class="food-nav" aria-label="Main Navigation">
            <a class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                        </svg>
                    </span>
                    <span class="nav-label">Dashboard</span>
                </span>
            </a>

            <div class="sidebar-group-label">Product Management</div>

            @php($isProductSection = request()->routeIs('admin.products.*') || request()->routeIs('admin.reviews.*'))
            <a class="nav-item-link {{ $isProductSection ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="21 8 21 21 3 21 3 8"></polyline>
                            <rect x="1" y="3" width="22" height="5" rx="1"></rect>
                            <line x1="10" y1="12" x2="14" y2="12"></line>
                        </svg>
                    </span>
                    <span class="nav-label">Manage Product</span>
                </span>
                <svg class="nav-chevron" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="{{ $isProductSection ? '6 9 12 15 18 9' : '9 18 15 12 9 6' }}"></polyline></svg>
            </a>

            @if($isProductSection)
                <div class="sidebar-submenu">
                    <a class="{{ request()->routeIs('admin.products.index') && !in_array(request('status'), ['hidden', 'active', 'new']) ? 'is-sub-active' : '' }}" href="{{ route('admin.products.index') }}">All Products</a>
                    <a class="{{ request()->routeIs('admin.products.index') && request('status') === 'hidden' ? 'is-sub-active' : '' }}" href="{{ route('admin.products.index', ['status' => 'hidden']) }}">Draft Products</a>
                    <a class="{{ request()->routeIs('admin.products.index') && request('status') === 'active' ? 'is-sub-active' : '' }}" href="{{ route('admin.products.index', ['status' => 'active']) }}">Stock Products</a>
                    <a class="{{ request()->routeIs('admin.reviews.*') ? 'is-sub-active' : '' }}" href="{{ route('admin.reviews.index') }}">Product Review</a>
                </div>
            @endif

            <a class="nav-item-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="18" cy="5" r="3"></circle>
                            <circle cx="6" cy="12" r="3"></circle>
                            <circle cx="18" cy="19" r="3"></circle>
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                        </svg>
                    </span>
                    <span class="nav-label">Categories &amp; Attributes</span>
                </span>
            </a>

            <a class="nav-item-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}" href="{{ route('admin.inventory.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 9l1-5h16l1 5"></path>
                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"></path>
                            <path d="M5 12v8h14v-8"></path>
                        </svg>
                    </span>
                    <span class="nav-label">Manage Inventory</span>
                </span>
            </a>

            <div class="sidebar-group-label">Order Management</div>

            <a class="nav-item-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </span>
                    <span class="nav-label">Orders</span>
                </span>
            </a>

            <a class="nav-item-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}" href="{{ route('admin.analytics.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                    </span>
                    <span class="nav-label">Analytics</span>
                </span>
            </a>

            <a class="nav-item-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M14.5 9.5a2.5 2.5 0 0 0-5 0c0 1.5 2.5 1.5 2.5 3a2.5 2.5 0 0 1-5 0"></path>
                            <line x1="12" y1="6" x2="12" y2="18"></line>
                        </svg>
                    </span>
                    <span class="nav-label">Transactions &amp; Reports</span>
                </span>
            </a>

            <div class="sidebar-group-label">User Management</div>

            <a class="nav-item-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                    <span class="nav-label">Customers</span>
                </span>
            </a>

            <a class="nav-item-link {{ request()->routeIs('admin.marketing.*') || request()->routeIs('admin.subscribers.*') ? 'active' : '' }}" href="{{ route('admin.marketing.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </span>
                    <span class="nav-label">Marketing</span>
                </span>
            </a>

            <a class="nav-item-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                <span class="nav-left">
                    <span class="nav-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                    </span>
                    <span class="nav-label">Settings</span>
                </span>
            </a>
        </nav>

        <!-- Clean Sidebar Footer -->
        <div class="sidebar-clean-footer">
            <a href="{{ route('store.home') }}" target="_blank" class="sidebar-footer-link">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                <span>View Storefront</span>
            </a>
            @if(auth()->check())
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="sidebar-footer-logout">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            @endif
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="food-main-wrapper">
        <!-- Topbar Header -->
        <header class="food-topbar">
            <div class="food-topbar-title">
                <h2>@yield('title', 'Dashboard')</h2>
            </div>

            <!-- Global Search Bar -->
            <form class="food-search-box" action="{{ request()->routeIs('admin.orders.*') ? route('admin.orders.index') : route('admin.products.index') }}" method="GET">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ request()->routeIs('admin.orders.*') ? 'Search orders by # or customer...' : 'Search products, catalog...' }}" aria-label="Search">
            </form>

            <!-- Topbar Actions -->
            <div class="food-topbar-actions">
                <!-- View Store Button -->
                <a href="{{ route('store.home') }}" target="_blank" class="topbar-store-btn" title="View Customer Storefront">
                    <span>View Store</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                </a>

                <!-- Notifications Dropdown (Live Database Notifications) -->
                <?php
                    $adminNotifs = collect();
                    try {
                        $recentOrders = \App\Models\Order::latest()->limit(2)->get();
                        foreach ($recentOrders as $ord) {
                            $adminNotifs->push([
                                'type' => 'order',
                                'title' => 'Order #' . $ord->order_number,
                                'desc' => ($ord->customer_name ?? 'Customer') . ' • $' . number_format((float) $ord->total_amount, 2),
                                'time' => $ord->created_at ? $ord->created_at->diffForHumans() : 'Just now',
                                'url' => route('admin.orders.show', $ord->id),
                            ]);
                        }
                        $lowStockProd = \App\Models\Product::where('is_active', true)->where('stock', '<=', 10)->orderBy('stock')->first();
                        if ($lowStockProd) {
                            $adminNotifs->push([
                                'type' => 'alert',
                                'title' => 'Low Inventory Alert',
                                'desc' => ($lowStockProd->name_en ?: $lowStockProd->name_km) . ' (' . $lowStockProd->stock . ' left)',
                                'time' => 'Stock check',
                                'url' => route('admin.inventory.index'),
                            ]);
                        }
                    } catch (\Throwable $e) {
                        $adminNotifs = collect();
                    }
                ?>
                <div class="topbar-dropdown-wrapper" style="position: relative;">
                    <button type="button" id="notifDropdownBtn" class="topbar-icon-btn {{ $adminNotifs->count() > 0 ? 'has-badge' : '' }}" aria-label="Notifications" onclick="toggleNotifMenu()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        @if($adminNotifs->count() > 0)
                            <span id="notifBadge" class="badge-count">{{ $adminNotifs->count() }}</span>
                        @endif
                    </button>

                    <div id="notifDropdownMenu" class="topbar-dropdown-menu pro-dropdown-menu" style="display: none;">
                        <div class="dropdown-header">
                            <h4>Notifications</h4>
                            <button type="button" class="dropdown-mark-read" onclick="clearNotifBadge()">Mark all read</button>
                        </div>
                        <div class="dropdown-list">
                            @forelse($adminNotifs as $notif)
                                <a href="{{ $notif['url'] }}" class="dropdown-item">
                                    <span class="item-icon {{ $notif['type'] === 'alert' ? 'icon-alert' : 'icon-order' }}">
                                        @if($notif['type'] === 'alert')
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        @else
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                                        @endif
                                    </span>
                                    <div class="item-content">
                                        <strong>{{ $notif['title'] }}</strong>
                                        <p>{{ $notif['desc'] }}</p>
                                        <small>{{ $notif['time'] }}</small>
                                    </div>
                                </a>
                            @empty
                                <div style="padding: 18px; text-align: center; color: #64748b; font-size: 12.5px;">No new notifications</div>
                            @endforelse
                        </div>
                        <div class="dropdown-footer">
                            <a href="{{ route('admin.orders.index') }}">View All Orders →</a>
                        </div>
                    </div>
                </div>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}" class="topbar-icon-btn" aria-label="Settings" title="Admin Settings">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                </a>

                <!-- User Profile -->
                <div class="food-user-profile-wrapper" style="position: relative;">
                    <div class="food-user-profile" onclick="toggleProfileMenu()" style="cursor: pointer;">
                        <span class="user-avatar dara-user-avatar">{{ strtoupper(substr(auth()->user()?->name ?? 'D', 0, 1)) }}</span>
                        <div class="user-info">
                            <span class="user-name" title="{{ auth()->user()?->name }}">{{ \Illuminate\Support\Str::before(auth()->user()?->name ?? 'Dara Admin', ' (') }}</span>
                            <span class="user-role">{{ auth()->user()?->is_admin ? 'Store Owner' : 'Manager' }}</span>
                        </div>
                        <svg class="chevron-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>

                    <div id="profileDropdownMenu" class="topbar-dropdown-menu pro-dropdown-menu" style="display: none; width: 230px; right: 0;">
                        <div class="dropdown-header">
                            <div>
                                <strong>{{ auth()->user()?->name ?? 'Admin' }}</strong>
                                <small style="display: block; color: var(--food-muted); font-size: 11px;">{{ auth()->user()?->email ?? 'admin@collectiontrend.com' }}</small>
                            </div>
                        </div>
                        <div class="dropdown-list" style="padding: 6px;">
                            <a href="{{ route('admin.settings.index') }}" class="dropdown-item pro-dropdown-link">
                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                <span>Settings</span>
                            </a>
                            <a href="{{ route('store.home') }}" target="_blank" class="dropdown-item pro-dropdown-link">
                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                <span>View Storefront</span>
                            </a>
                            @if(auth()->check())
                                <div style="height: 1px; background: #f1f5f9; margin: 4px 6px;"></div>
                                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item pro-dropdown-link danger">
                                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('status'))
            <div class="food-alert food-alert-success">{{ session('status') }}</div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="food-alert food-alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Main Body Content -->
        <main class="food-content">
            @yield('content')
        </main>
    </div>

    <!-- Storefront Mobile QR Preview Modal (New Feature) -->
    <div id="storeQrModal" class="admin-qr-modal-backdrop" style="display: none;" onclick="handleModalBackdropClick(event)">
        <div class="admin-qr-modal-dialog">
            <div class="qr-modal-head">
                <div class="qr-head-left">
                    <span class="qr-device-icon">📱</span>
                    <div>
                        <h4 class="qr-modal-title">Mobile Storefront Preview</h4>
                        <span class="qr-modal-sub">ស្កេនមើលទម្រង់ទូរស័ព្ទដៃជាក់ស្តែង</span>
                    </div>
                </div>
                <button type="button" class="qr-modal-close" onclick="closeQrModal()" title="Close">&times;</button>
            </div>
            <div class="qr-modal-body">
                <div class="qr-code-frame">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode(route('store.home')) }}&bgcolor=ffffff&color=10291f&margin=2" alt="Collection Trend Storefront QR" class="qr-image" width="180" height="180">
                </div>
                <p class="qr-desc">ប្រើកាមេរ៉ាទូរស័ព្ទរបស់អ្នក ដើម្បីស្កេនបើកមើលទំព័រហាង Collection Trend លើទូរស័ព្ទដៃបានភ្លាមៗ។</p>
                <div class="qr-url-box">
                    <input type="text" value="{{ route('store.home') }}" readonly id="modalStoreUrlInput">
                    <button type="button" onclick="copyModalUrl(this)">Copy Link</button>
                </div>
            </div>
            <div class="qr-modal-foot">
                <a href="{{ route('store.home') }}" target="_blank" class="qr-open-btn">
                    <span>Open in Browser ↗</span>
                </a>
            </div>
        </div>
    </div>

    <script>
    function toggleNotifMenu() {
        const menu = document.getElementById('notifDropdownMenu');
        const profMenu = document.getElementById('profileDropdownMenu');
        if (profMenu) profMenu.style.display = 'none';
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    function clearNotifBadge() {
        const badge = document.getElementById('notifBadge');
        if (badge) badge.style.display = 'none';
    }

    function toggleProfileMenu() {
        const menu = document.getElementById('profileDropdownMenu');
        const notifMenu = document.getElementById('notifDropdownMenu');
        if (notifMenu) notifMenu.style.display = 'none';
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.topbar-dropdown-wrapper') && !e.target.closest('.food-user-profile-wrapper')) {
            const notifMenu = document.getElementById('notifDropdownMenu');
            const profMenu = document.getElementById('profileDropdownMenu');
            if (notifMenu) notifMenu.style.display = 'none';
            if (profMenu) profMenu.style.display = 'none';
        }
    });

    // Cambodia Live Clock in Sidebar
    function updateCambodiaClock() {
        const el = document.getElementById('sidebarCambodiaClock');
        if (!el) return;
        try {
            const now = new Date();
            const formatter = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Phnom_Penh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
            el.textContent = '🇰🇭 ' + formatter.format(now);
        } catch (err) {
            const now = new Date();
            el.textContent = '🇰🇭 ' + now.toLocaleTimeString();
        }
    }
    setInterval(updateCambodiaClock, 1000);
    updateCambodiaClock();

    // Copy Storefront Link Helper
    function copyStoreUrl(btn) {
        const url = '{{ route('store.home') }}';
        navigator.clipboard.writeText(url).then(() => {
            const span = document.getElementById('copyUrlBtnText');
            if (span) span.textContent = 'Copied! ✓';
            btn.classList.add('is-copied');
            setTimeout(() => {
                if (span) span.textContent = 'Copy Link';
                btn.classList.remove('is-copied');
            }, 2000);
        }).catch(() => {
            alert('Store URL: ' + url);
        });
    }

    function copyModalUrl(btn) {
        const input = document.getElementById('modalStoreUrlInput');
        if (!input) return;
        input.select();
        navigator.clipboard.writeText(input.value).then(() => {
            const old = btn.textContent;
            btn.textContent = 'Copied! ✓';
            setTimeout(() => { btn.textContent = old; }, 2000);
        });
    }

    // QR Code Modal Dialog
    function openQrModal() {
        const modal = document.getElementById('storeQrModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeQrModal() {
        const modal = document.getElementById('storeQrModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    function handleModalBackdropClick(e) {
        if (e.target.id === 'storeQrModal') {
            closeQrModal();
        }
    }
    </script>
</body>
</html>
