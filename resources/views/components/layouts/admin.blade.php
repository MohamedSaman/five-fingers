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

    <title>{{ $title ?? 'Five Fingers — Inventory & POS' }}</title>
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
        <aside class="sidebar" aria-label="Primary Navigation">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-wrap">
                    <img src="{{ asset('images/five-fingers-logo.png') }}" alt="Five Fingers Logo" class="sidebar-brand-logo">
                    <div class="sidebar-brand-text">
                        <span class="sidebar-brand-name">FIVE FINGERS</span>
                        <span class="sidebar-brand-sub">Inventory · POS</span>
                    </div>
                </a>
            </div>

            <ul class="nav flex-column">
                <li class="sidebar-section-label">Core</li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-grid-1x2"></i> <span>Overview Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('production.products') }}">
                        <i class="bi bi-gem" style="color:#d9b45a"></i> <span>Atelier Production</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('website.home') }}" target="_blank">
                        <i class="bi bi-shop-window"></i> <span>Online Storefront <i class="bi bi-box-arrow-up-right ms-1" style="font-size:10px;opacity:0.7"></i></span>
                    </a>
                </li>

                <li class="sidebar-section-label">Catalog & Stock</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#inventorySubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="inventorySubmenu">
                        <i class="bi bi-box-seam"></i> <span>Products & Catalog</span>
                    </a>
                    <div class="collapse" id="inventorySubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.Productes') }}">
                                    <i class="bi bi-card-list"></i> <span>Product Catalog</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.Product-brand') }}">
                                    <i class="bi bi-tags"></i> <span>Product Brands</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.Product-category') }}">
                                    <i class="bi bi-layers"></i> <span>Categories</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-section-label">Sales & Billing</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#salesSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="salesSubmenu">
                        <i class="bi bi-receipt"></i> <span>Sales & POS</span>
                    </a>
                    <div class="collapse" id="salesSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.sales-system') }}">
                                    <i class="bi bi-plus-circle"></i> <span>New Wholesale / Sale</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.sales-list') }}">
                                    <i class="bi bi-table"></i> <span>Sales Invoices</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.pos-sales') }}">
                                    <i class="bi bi-shop"></i> <span>POS Transactions</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#stockSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="stockSubmenu">
                        <i class="bi bi-file-earmark-text"></i> <span>Quotations</span>
                    </a>
                    <div class="collapse" id="stockSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.quotation-system') }}">
                                    <i class="bi bi-file-plus"></i> <span>Create Quotation</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.quotation-list') }}">
                                    <i class="bi bi-card-list"></i> <span>All Quotations</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-section-label">Procurement & Returns</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#purchaseSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="purchaseSubmenu">
                        <i class="bi bi-truck"></i> <span>Purchasing</span>
                    </a>
                    <div class="collapse" id="purchaseSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.purchase-order-list') }}">
                                    <i class="bi bi-journal-bookmark"></i> <span>Purchase Orders</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.grn') }}">
                                    <i class="bi bi-boxes"></i> <span>Goods Receive (GRN)</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#returnSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="returnSubmenu">
                        <i class="bi bi-arrow-counterclockwise"></i> <span>Returns</span>
                    </a>
                    <div class="collapse" id="returnSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.return-product') }}">
                                    <i class="bi bi-arrow-return-left"></i> <span>Add Customer Return</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.return-list') }}">
                                    <i class="bi bi-list-check"></i> <span>Customer Returns</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.return-supplier') }}">
                                    <i class="bi bi-arrow-return-left"></i> <span>Add Supplier Return</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.list-supplier-return') }}">
                                    <i class="bi bi-list-check"></i> <span>Supplier Returns</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-section-label">Finance & Treasury</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#paymentSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="paymentSubmenu">
                        <i class="bi bi-receipt-cutoff"></i> <span>Payments & Receipts</span>
                    </a>
                    <div class="collapse" id="paymentSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.add-customer-receipt') }}">
                                    <i class="bi bi-person-plus"></i> <span>Customer Receipt</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.list-customer-receipt') }}">
                                    <i class="bi bi-people-fill"></i> <span>Customer Receipt Log</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.add-supplier-receipt') }}">
                                    <i class="bi bi-truck-flatbed"></i> <span>Supplier Payment</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.list-supplier-receipt') }}">
                                    <i class="bi bi-clipboard-data"></i> <span>Supplier Payment Log</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#banksSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="banksSubmenu">
                        <i class="bi bi-bank"></i> <span>Cheques & Banking</span>
                    </a>
                    <div class="collapse" id="banksSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.day-summary') }}">
                                    <i class="bi bi-cash-stack"></i> <span>Cash Deposit</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.cheque-list') }}">
                                    <i class="bi bi-card-text"></i> <span>Cheque Register</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.return-cheque') }}">
                                    <i class="bi bi-arrow-left-right"></i> <span>Returned Cheques</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.expenses') }}">
                        <i class="bi bi-wallet2"></i> <span>Expenses</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.income') }}">
                        <i class="bi bi-calendar2-check"></i> <span>Day Summary</span>
                    </a>
                </li>

                <li class="sidebar-section-label">People & Insights</li>
                <li class="nav-item">
                    <a class="nav-link dropdown-toggle" href="#peopleSubmenu" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="peopleSubmenu">
                        <i class="bi bi-people"></i> <span>Directory & People</span>
                    </a>
                    <div class="collapse" id="peopleSubmenu">
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.supplier-management') }}">
                                    <i class="bi bi-building"></i> <span>Suppliers</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.manage-customer') }}">
                                    <i class="bi bi-person-lines-fill"></i> <span>Customers</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.manage-staff') }}">
                                    <i class="bi bi-person-badge"></i> <span>Staff Members</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.reports') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> <span>Reports Center</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.analytics') }}">
                        <i class="bi bi-bar-chart-line"></i> <span>Analytics</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.profit-loss') }}">
                        <i class="bi bi-graph-up-arrow"></i> <span>Profit & Loss</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.settings') }}">
                        <i class="bi bi-sliders"></i> <span>System Settings</span>
                    </a>
                </li>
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
                    <span class="badge bg-primary">Atelier ERP</span>
                </div>
            </div>

            @php
                use App\Models\CashInHand as CashModel;
                $cashInHand = CashModel::where('key', 'cash in hand')->value('value') ?? 0;
            @endphp

            <div class="d-flex align-items-center gap-2 ms-auto">
                <!-- POS Quick Launch Pill -->
                <button type="button" class="topbar-pill pos-pill" onclick="handlePOSClick()" title="Open Point of Sale Terminal">
                    <i class="bi bi-terminal-plus"></i>
                    <span>POS Terminal</span>
                </button>

                <!-- Reopen POS Button (visible only if today's POS session is closed) -->
                <div id="reopenPosBtnContainer" style="display:none;">
                    <button type="button" class="topbar-pill" style="border-color:var(--red-line);color:var(--red);background:var(--red-soft)" onclick="showReopenPOSModal()" title="Reopen Closed Register">
                        <i class="bi bi-unlock"></i>
                        <span class="d-none d-sm-inline">Reopen POS</span>
                    </button>
                </div>

                <!-- Switch to Production Atelier -->
                <a href="{{ route('production.products') }}" class="topbar-pill d-none d-sm-inline-flex" title="Switch to Jewellery Production Atelier">
                    <i class="bi bi-gem" style="color:var(--gold)"></i>
                    <span>Production</span>
                </a>

                <!-- Theme Toggle Button -->
                <button type="button" class="topbar-icon-btn" id="themeToggleBtn" onclick="toggleAtelierTheme()" title="Switch Light / Dark Theme" aria-label="Toggle color theme">
                    <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
                </button>

                <!-- Admin Profile Dropdown -->
                <div class="dropdown">
                    <div class="admin-info dropdown-toggle" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                        <div class="admin-name d-none d-sm-block">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <i class="bi bi-chevron-down" style="font-size:10px;opacity:0.65"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li class="px-3 py-2 border-bottom" style="border-color:var(--line) !important">
                            <div class="fw-bold" style="font-size:13px;color:var(--text)">{{ auth()->user()->name ?? 'Administrator' }}</div>
                            <div style="font-size:11.5px;color:var(--text-3)">{{ auth()->user()->email ?? '' }}</div>
                        </li>
                        <li class="mt-1">
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="bi bi-person me-2"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.settings') }}">
                                <i class="bi bi-gear me-2"></i>System Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('production.products') }}">
                                <i class="bi bi-gem me-2"></i>Production Atelier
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

        <!-- Modal for Updating Cash-in-Hand -->
        <div class="modal fade" id="editCashAdminModal" tabindex="-1" aria-labelledby="editCashAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-wallet2 me-2" style="color:var(--gold)"></i> Open POS Session — {{ date('M d, Y') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('admin.updateCashInHand') }}" method="POST" id="cashInHandForm">
                        @csrf
                        <div class="modal-body">
                            @php
                                use App\Models\POSSession;
                                use Carbon\Carbon;

                                $yesterday = Carbon::yesterday();
                                $yesterdaySession = POSSession::where('user_id', Auth::id())
                                    ->where('session_date', $yesterday)
                                    ->where('status', 'closed')
                                    ->first();

                                $lastClosingCash = $yesterdaySession ? $yesterdaySession->closing_cash : $cashInHand;
                            @endphp

                            <div class="mb-4">
                                <label class="form-label fw-semibold">Opening Cash Amount *</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number"
                                        step="0.01"
                                        class="form-control form-control-lg"
                                        name="newCashInHand"
                                        id="openingCashInput"
                                        value="{{ number_format($lastClosingCash, 2, '.', '') }}"
                                        placeholder="Enter opening cash amount"
                                        required>
                                </div>
                                <div class="form-text" style="color:var(--text-3)">
                                    Enter the cash amount to start your POS session
                                </div>
                            </div>

                            @if($yesterdaySession)
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Yesterday's Closing Cash:</strong> Rs. {{ number_format($yesterdaySession->closing_cash, 2) }}
                                <br>
                                <small class="text-muted">{{ $yesterday->format('M d, Y') }}</small>
                            </div>
                            @endif

                            <div class="p-3 rounded-3" style="background:var(--green-soft);border:1px solid var(--green-line)">
                                <h6 class="fw-bold mb-2" style="color:var(--text)">
                                    <i class="bi bi-calculator me-2" style="color:var(--green)"></i> System Cash in Hand
                                </h6>
                                <div class="d-flex justify-content-between small">
                                    <span style="color:var(--text-2)">Current Balance:</span>
                                    <span class="fw-bold" style="color:var(--green)">Rs. {{ number_format($cashInHand, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2-circle me-1"></i> Open POS Session
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="main-content">
            {{ $slot }}
        </main>

        <!-- Reopen POS Confirmation Modal -->
        <div class="modal fade" id="reopenPOSModal" tabindex="-1" aria-labelledby="reopenPOSModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reopenPOSModalLabel">
                            <i class="bi bi-unlock me-2" style="color:var(--red)"></i> Reopen POS Session
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Are you sure you want to change today's POS session status from <strong>Closed</strong> to <strong>Open</strong>?<br>This will allow new POS sales for today.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="reopenPOSSession()">Yes, Reopen POS</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @livewireScripts
    <script>
        // Theme synchronization & toggle (following modern-web-guidance dark-mode-toggle)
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

        window.addEventListener('storage', function(e) {
            if (e.key === 'color-scheme' || e.key === 'production-theme') {
                const val = localStorage.getItem('color-scheme') || localStorage.getItem('production-theme');
                const meta = document.querySelector('meta[name="color-scheme"]');
                if (val === 'dark' || val === 'light') {
                    if (meta) meta.content = val;
                    document.documentElement.setAttribute('data-theme', val);
                } else {
                    if (meta) meta.content = 'light dark';
                    document.documentElement.setAttribute('data-theme', window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                }
                syncThemeToggleIcon();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            syncThemeToggleIcon();

            const sidebarToggler = document.getElementById('sidebarToggler');
            const sidebar = document.querySelector('.sidebar');
            const topBar = document.querySelector('.top-bar');
            const mainContent = document.querySelector('.main-content');

            function initializeSidebar() {
                const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
                if (sidebarCollapsed && window.innerWidth >= 768) {
                    sidebar.classList.add('collapsed');
                    topBar.classList.add('collapsed');
                    mainContent.classList.add('collapsed');
                }
                if (window.innerWidth < 768) {
                    sidebar.classList.remove('show');
                    topBar.classList.remove('collapsed');
                    mainContent.classList.remove('collapsed');
                }
            }

            function toggleSidebar(event) {
                if (event) event.stopPropagation();
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                    topBar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed');
                    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
                }
            }

            if (sidebarToggler && sidebar) {
                initializeSidebar();
                sidebarToggler.addEventListener('click', toggleSidebar);

                document.addEventListener('click', function(event) {
                    if (window.innerWidth < 768 &&
                        sidebar.classList.contains('show') &&
                        !sidebar.contains(event.target) &&
                        !sidebarToggler.contains(event.target)) {
                        sidebar.classList.remove('show');
                    }
                });

                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 768) {
                        sidebar.classList.remove('show');
                        const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
                        sidebar.classList.toggle('collapsed', sidebarCollapsed);
                        topBar.classList.toggle('collapsed', sidebarCollapsed);
                        mainContent.classList.toggle('collapsed', sidebarCollapsed);
                    } else {
                        topBar.classList.remove('collapsed');
                        mainContent.classList.remove('collapsed');
                    }
                });
            }

            // Tab Switching Functionality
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

            // Set active sidebar menu item
            function setActiveMenuItem() {
                const currentPath = window.location.pathname;
                document.querySelectorAll('.sidebar .nav-link').forEach(link => link.classList.remove('active'));
                document.querySelectorAll('.collapse').forEach(submenu => submenu.classList.remove('show'));
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => toggle.setAttribute('aria-expanded', 'false'));

                let activeFound = false;
                document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                    const href = link.getAttribute('href');
                    if (href && href !== '#' && !href.startsWith('#')) {
                        const hrefPath = href.replace(/^(https?:\/\/[^\/]+)/, '').split('?')[0];
                        if (currentPath === hrefPath) {
                            link.classList.add('active');
                            activeFound = true;
                            const submenu = link.closest('.collapse');
                            if (submenu) {
                                submenu.classList.add('show');
                                const parentToggle = document.querySelector(`[href="#${submenu.id}"]`);
                                if (parentToggle) {
                                    parentToggle.classList.add('active');
                                    parentToggle.setAttribute('aria-expanded', 'true');
                                }
                            }
                        }
                    }
                });

                if (!activeFound) {
                    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                        const href = link.getAttribute('href');
                        if (href && href !== '#' && !href.startsWith('#')) {
                            const hrefPath = href.replace(/^(https?:\/\/[^\/]+)/, '').split('?')[0];
                            if (hrefPath !== '/' && currentPath.includes(hrefPath)) {
                                link.classList.add('active');
                                const submenu = link.closest('.collapse');
                                if (submenu) {
                                    submenu.classList.add('show');
                                    const parentToggle = document.querySelector(`[href="#${submenu.id}"]`);
                                    if (parentToggle) {
                                        parentToggle.classList.add('active');
                                        parentToggle.setAttribute('aria-expanded', 'true');
                                    }
                                }
                            }
                        }
                    });
                }
            }

            setActiveMenuItem();
        });

        window.addEventListener('close-modal', event => {
            const modalId = event.detail.modalId;
            const modalEl = document.getElementById(modalId);
            if (modalEl) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
        });

        function checkPOSSessionStatus() {
            fetch("{{ route('admin.check-pos-session') }}", {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                const reopenBtnContainer = document.getElementById('reopenPosBtnContainer');
                if (reopenBtnContainer) {
                    reopenBtnContainer.style.display = data.closed === true ? '' : 'none';
                }
            })
            .catch(() => {
                const reopenBtnContainer = document.getElementById('reopenPosBtnContainer');
                if (reopenBtnContainer) reopenBtnContainer.style.display = 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', checkPOSSessionStatus);

        function handlePOSClick() {
            fetch("{{ route('admin.check-pos-session') }}", {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.closed === true) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Register Already Closed',
                        text: 'The POS register has already been closed for today. You cannot access the POS system again until tomorrow.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#b38827'
                    });
                    return;
                }
                window.open("{{ route('admin.store-billing') }}", '_blank');
            })
            .catch(() => {
                window.open("{{ route('admin.store-billing') }}", '_blank');
            });
        }

        function showReopenPOSModal() {
            const modal = new bootstrap.Modal(document.getElementById('reopenPOSModal'));
            modal.show();
        }

        function reopenPOSSession() {
            const modal = bootstrap.Modal.getInstance(document.getElementById('reopenPOSModal'));
            if (modal) modal.hide();
            window.location.href = "{{ route('admin.store-billing') }}";
        }

        const cashForm = document.getElementById('cashInHandForm');
        if (cashForm) {
            cashForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('editCashAdminModal'));
                        if (modal) modal.hide();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Cash-in-Hand updated successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = "{{ route('admin.store-billing') }}";
                        });
                    } else {
                        Swal.fire('Error!', data.message || 'Failed to update cash-in-hand', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error!', 'An error occurred while updating cash-in-hand', 'error');
                });
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
