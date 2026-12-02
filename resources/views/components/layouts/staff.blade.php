<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <script>
        (function() {
            try {
                var stored = localStorage.getItem('color-scheme') || localStorage.getItem('production-theme');
                if (stored === 'dark' || stored === 'light') {
                    document.querySelector('meta[name="color-scheme"]').content = stored;
                    document.documentElement.setAttribute('data-theme', stored);
                } else {
                    document.querySelector('meta[name="color-scheme"]').content = 'light dark';
                    var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    document.documentElement.setAttribute('data-theme', sysDark ? 'dark' : 'light');
                }
            } catch (e) {}
        })();
    </script>

    <title>{{ $title ?? 'Five Fingers — Staff Portal' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/five-fingers-logo.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Barcode scanner library -->
    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Atelier Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=JetBrains+Mono:wght@500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @livewireStyles
    @stack('styles')

    <!-- Five Fingers Atelier Unified Design System -->
    <link rel="stylesheet" href="{{ asset('css/inventory-atelier.css') }}?v={{ filemtime(public_path('css/inventory-atelier.css')) }}">
</head>

<body>
    <div class="d-flex">
        <!-- ============ SIDEBAR ============ -->
        <aside class="sidebar" aria-label="Staff Navigation">
            <div class="sidebar-header">
                <a href="{{ route('staff.dashboard') }}" class="sidebar-brand-wrap">
                    <img src="{{ asset('images/five-fingers-logo.png') }}" alt="Five Fingers Logo" class="sidebar-brand-logo">
                    <div class="sidebar-brand-text">
                        <span class="sidebar-brand-name">FIVE FINGERS</span>
                        <span class="sidebar-brand-sub">Staff · Showroom</span>
                    </div>
                </a>
            </div>

            <ul class="nav flex-column">
                <li class="sidebar-section-label">Workspace</li>
                @if(auth()->user()->hasPermission('menu_dashboard'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Overview</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_pos'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.store-billing') }}" target="_blank">
                        <i class="bi bi-terminal-plus" style="color:#d9b45a"></i> <span>POS Terminal</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_products'))
                <li class="sidebar-section-label">Catalog &amp; Sales</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#inventorySubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="inventorySubmenu">
                        <i class="bi bi-box-seam"></i> <span>Products</span>
                    </a>
                    <div class="collapse" id="inventorySubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_products_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.Productes') }}">
                                    <i class="bi bi-card-list"></i> <span>Product Catalog</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_products_brand'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.Product-brand') }}">
                                    <i class="bi bi-tags"></i> <span>Product Brands</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_products_category'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.Product-category') }}">
                                    <i class="bi bi-layers"></i> <span>Categories</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_sales'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#salesSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="salesSubmenu">
                        <i class="bi bi-receipt"></i> <span>Sales</span>
                    </a>
                    <div class="collapse" id="salesSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_sales_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.sales-system') }}">
                                    <i class="bi bi-plus-circle"></i> <span>Add Sales</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_sales_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.sales-list') }}">
                                    <i class="bi bi-table"></i> <span>Sales Invoices</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_sales_pos'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.pos-sales') }}">
                                    <i class="bi bi-shop"></i> <span>POS Sales</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_quotation'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#stockSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="stockSubmenu">
                        <i class="bi bi-file-earmark-text"></i> <span>Quotations</span>
                    </a>
                    <div class="collapse" id="stockSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_quotation_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.quotation-system') }}">
                                    <i class="bi bi-file-plus"></i> <span>Create Quotation</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_quotation_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.quotation-list') }}">
                                    <i class="bi bi-card-list"></i> <span>All Quotations</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_purchase'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#purchaseSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="purchaseSubmenu">
                        <i class="bi bi-truck"></i> <span>Purchasing</span>
                    </a>
                    <div class="collapse" id="purchaseSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_purchase_order'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.purchase-order-list') }}">
                                    <i class="bi bi-journal-bookmark"></i> <span>Purchase Order</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_purchase_grn'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.grn') }}">
                                    <i class="bi bi-boxes"></i> <span>GRN</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_return'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#returnSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="returnSubmenu">
                        <i class="bi bi-arrow-counterclockwise"></i> <span>Returns</span>
                    </a>
                    <div class="collapse" id="returnSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_return_customer_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.return-product') }}">
                                    <i class="bi bi-arrow-return-left"></i> <span>Add Customer Return</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_return_customer_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.return-list') }}">
                                    <i class="bi bi-list-check"></i> <span>List Customer Return</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_return_supplier_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.return-supplier') }}">
                                    <i class="bi bi-arrow-return-left"></i> <span>Add Supplier Return</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_return_supplier_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.list-supplier-return') }}">
                                    <i class="bi bi-list-check"></i> <span>List Supplier Return</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_banks'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#banksSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="banksSubmenu">
                        <i class="bi bi-bank"></i> <span>Cheques &amp; Banks</span>
                    </a>
                    <div class="collapse" id="banksSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_banks_deposit'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.income') }}">
                                    <i class="bi bi-cash-stack"></i> <span>Deposit By Cash</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_banks_cheque_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.cheque-list') }}">
                                    <i class="bi bi-card-text"></i> <span>Cheque List</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_banks_return_cheque'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.return-cheque') }}">
                                    <i class="bi bi-arrow-left-right"></i> <span>Return Cheque</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_expenses'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.expenses') }}">
                        <i class="bi bi-wallet2"></i> <span>Expenses</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_payment'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#paymentSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="paymentSubmenu">
                        <i class="bi bi-receipt-cutoff"></i> <span>Payment Management</span>
                    </a>
                    <div class="collapse" id="paymentSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_payment_customer_receipt_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.add-customer-receipt') }}">
                                    <i class="bi bi-person-plus"></i> <span>Add Customer Receipt</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_payment_customer_receipt_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.list-customer-receipt') }}">
                                    <i class="bi bi-people-fill"></i> <span>List Customer Receipt</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_payment_supplier_add'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.add-supplier-receipt') }}">
                                    <i class="bi bi-truck-flatbed"></i> <span>Add Supplier Payment</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_payment_supplier_list'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.list-supplier-receipt') }}">
                                    <i class="bi bi-clipboard-data"></i> <span>List Supplier Payment</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_people'))
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#peopleSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="peopleSubmenu">
                        <i class="bi bi-people"></i> <span>People</span>
                    </a>
                    <div class="collapse" id="peopleSubmenu">
                        <ul class="nav flex-column">
                            @if(auth()->user()->hasPermission('menu_people_suppliers'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.supplier-management') }}">
                                    <i class="bi bi-building"></i> <span>List Suppliers</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_people_customers'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.manage-customer') }}">
                                    <i class="bi bi-person-lines-fill"></i> <span>List Customer</span>
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('menu_people_staff'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('staff.manage-staff') }}">
                                    <i class="bi bi-person-badge"></i> <span>List Staff</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_reports'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.reports') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> <span>Reports</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->hasPermission('menu_analytics'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.analytics') }}">
                        <i class="bi bi-bar-chart-line"></i> <span>Analytics</span>
                    </a>
                </li>
                @endif
            </ul>
        </aside>

        <!-- ============ TOP NAVIGATION BAR ============ -->
        <nav class="top-bar justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button id="sidebarToggler" type="button" class="topbar-toggle-btn" aria-label="Toggle Sidebar">
                    <i class="bi bi-layout-sidebar-inset fs-6"></i>
                </button>
                <div class="topbar-brand-title d-none d-md-flex">
                    <h5>Five Fingers Gem &amp; Jewellery</h5>
                    <span class="badge bg-primary">Staff Portal</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 ms-auto">
                @if(auth()->user()->hasPermission('menu_pos'))
                <a href="{{ route('staff.store-billing') }}" target="_blank" class="topbar-pill pos-pill">
                    <i class="bi bi-terminal-plus"></i>
                    <span>POS Terminal</span>
                </a>
                @endif

                <!-- Theme Toggle Button -->
                <button type="button" class="topbar-icon-btn" id="themeToggleBtn" onclick="toggleAtelierTheme()" title="Switch Light / Dark Theme" aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
                </button>

                <div class="dropdown">
                    <div class="admin-info dropdown-toggle" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}</div>
                        <div class="admin-name d-none d-sm-block">{{ auth()->user()->name ?? 'Staff' }}</div>
                        <i class="bi bi-chevron-down" style="font-size:10px;opacity:0.65"></i>
                    </div>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li class="px-3 py-2 border-bottom" style="border-color:var(--line) !important">
                            <div class="fw-bold" style="font-size:13px;color:var(--text)">{{ auth()->user()->name ?? 'Staff Member' }}</div>
                            <div style="font-size:11.5px;color:var(--text-3)">{{ auth()->user()->email ?? '' }}</div>
                        </li>
                        <li class="mt-1">
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="bi bi-person me-2"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('staff.settings') }}">
                                <i class="bi bi-gear me-2"></i>Settings
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            {{ $slot }}
        </main>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @livewireScripts
    <script>
        function syncThemeToggleIcon() {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const icon = document.getElementById('themeToggleIcon');
            if (icon) {
                icon.className = current === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
                icon.style.color = current === 'dark' ? 'var(--gold)' : 'var(--text-2)';
            }
        }

        function toggleAtelierTheme() {
            const current = document.documentElement.getAttribute('data-theme') ||
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            const target = current === 'dark' ? 'light' : 'dark';
            const sysScheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const meta = document.querySelector('meta[name="color-scheme"]');

            try {
                if (target === sysScheme) {
                    localStorage.removeItem('color-scheme');
                    if (meta) meta.content = 'light dark';
                } else {
                    localStorage.setItem('color-scheme', target);
                    if (meta) meta.content = target;
                }
                localStorage.setItem('production-theme', target);
            } catch (e) {}

            document.documentElement.setAttribute('data-theme', target);
            syncThemeToggleIcon();
        }

        document.addEventListener('DOMContentLoaded', function() {
            syncThemeToggleIcon();

            const sidebarToggler = document.getElementById('sidebarToggler');
            const sidebar = document.querySelector('.sidebar');
            const topBar = document.querySelector('.top-bar');
            const mainContent = document.querySelector('.main-content');

            const tabs = document.querySelectorAll('.content-tab');
            if (tabs.length > 0) {
                tabs.forEach(tab => {
                    tab.addEventListener('click', function() {
                        tabs.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                        document.querySelectorAll('.tab-content').forEach(content => {
                            content.classList.remove('active');
                        });
                        const tabId = this.getAttribute('data-tab');
                        const targetEl = document.getElementById(tabId);
                        if (targetEl) targetEl.classList.add('active');
                    });
                });
            }

            function setActiveMenu() {
                const currentPath = window.location.pathname;
                document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                    link.classList.remove('active');
                    const href = link.getAttribute('href');
                    if (href && href !== '#' && !href.startsWith('#')) {
                        const hrefPath = href.replace(/^(https?:\/\/[^\/]+)/, '').split('?')[0];
                        const isActive = currentPath === hrefPath ||
                            (currentPath.startsWith(hrefPath + '/') && hrefPath !== '/') ||
                            (currentPath === hrefPath + '.php');

                        if (isActive) {
                            link.classList.add('active');
                            const submenu = link.closest('.collapse');
                            if (submenu) {
                                submenu.classList.add('show');
                                const parentToggle = document.querySelector(`[data-bs-toggle="collapse"][href="#${submenu.id}"]`);
                                if (parentToggle) {
                                    parentToggle.classList.add('active');
                                    parentToggle.setAttribute('aria-expanded', 'true');
                                }
                            }
                        }
                    }
                });
            }

            setActiveMenu();

            function toggleSidebar(event) {
                if (event) event.stopPropagation();
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('show');
                    sidebar.classList.remove('collapsed');
                    topBar.classList.remove('collapsed');
                    mainContent.classList.remove('collapsed');
                } else {
                    sidebar.classList.toggle('collapsed');
                    topBar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed');
                    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
                }
            }

            if (sidebar) {
                if (sidebarToggler) {
                    sidebarToggler.addEventListener('click', toggleSidebar);
                }
                document.addEventListener('click', function(event) {
                    if (window.innerWidth < 768 &&
                        sidebar.classList.contains('show') &&
                        !sidebar.contains(event.target) &&
                        !(sidebarToggler && sidebarToggler.contains(event.target))) {
                        sidebar.classList.remove('show');
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
