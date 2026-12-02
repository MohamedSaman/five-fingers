<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Five Fingers jewellery manufacturing — production lifecycle, metal loss and cost tracking.">

    <title>{{ $title ?? 'Production' }} · Five Fingers</title>
    <link rel="icon" type="image/png" href="{{ asset('images/five-fingers-logo.png') }}">

    <meta name="color-scheme" content="light dark">
    <script>
        (function() {
            try {
                var savedTheme = localStorage.getItem('color-scheme') || localStorage.getItem('production-theme');
                if (savedTheme === 'light' || savedTheme === 'dark') {
                    document.querySelector('meta[name="color-scheme"]').content = savedTheme;
                    document.documentElement.setAttribute('data-theme', savedTheme);
                } else {
                    document.querySelector('meta[name="color-scheme"]').content = 'light dark';
                    var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    document.documentElement.setAttribute('data-theme', sysDark ? 'dark' : 'light');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=JetBrains+Mono:wght@500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/production.css') }}?v={{ filemtime(public_path('css/production.css')) }}">

    @livewireStyles
    @stack('styles')
</head>

@php
    $fullWidth = $fullWidth ?? false;
    $routeName = request()->route()?->getName() ?? '';
    $section = match (true) {
        str_starts_with($routeName, 'production.molds') => 'molds',
        str_starts_with($routeName, 'production.expenses') => 'expenses',
        str_starts_with($routeName, 'production.vault') => 'vault',
        str_starts_with($routeName, 'production.hr') => 'hr',
        default => 'products',
    };
    $qStatus = request('status');
    $qType = request('type');
    $qTab = request('tab', 'bullion');
@endphp

<body class="pd" x-data="{
    theme: document.documentElement.getAttribute('data-theme') || 'dark',
    toggleTheme() {
        const target = this.theme === 'dark' ? 'light' : 'dark';
        const sysScheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        const meta = document.querySelector('meta[name=&quot;color-scheme&quot;]');
        this.theme = target;
        document.documentElement.setAttribute('data-theme', target);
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
    }
}">

    <!-- ============ TOP BAR ============ -->
    <header class="pd-top">
        <a href="{{ route('production.products') }}" class="pd-brand" aria-label="Five Fingers production home">
            <img src="{{ asset('images/five-fingers-logo.png') }}" alt="">
            <div>
                <div class="pd-brand-name">FIVE FINGERS</div>
                <div class="pd-brand-sub">Atelier · Production</div>
            </div>
        </a>

        <nav class="pd-seg" aria-label="Sections">
            <a href="{{ route('production.products') }}" class="{{ $section === 'products' ? 'is-active' : '' }}">
                <i class="bi bi-gem"></i><span>Products</span>
            </a>
            <a href="{{ route('production.molds') }}" class="{{ $section === 'molds' ? 'is-active' : '' }}">
                <i class="bi bi-box-seam"></i><span>Master Molds</span>
            </a>
            <a href="{{ route('production.expenses') }}" class="{{ $section === 'expenses' ? 'is-active' : '' }}">
                <i class="bi bi-wallet2"></i><span>Expenses</span>
            </a>
            <a href="{{ route('production.vault') }}" class="{{ $section === 'vault' ? 'is-active' : '' }}">
                <i class="bi bi-safe2"></i><span>Purchasing</span>
            </a>
            <a href="{{ route('production.hr.staff') }}" class="{{ $section === 'hr' ? 'is-active' : '' }}">
                <i class="bi bi-people"></i><span>HR Management</span>
            </a>
        </nav>

        <div class="pd-top-right">
            <div class="pd-ticker" title="Reference spot price">
                <span class="live-dot"></span>
                <span>24K <b class="tnum">Rs 24,500</b>/g</span>
                <span class="sep"></span>
                <span>18K <b class="tnum">Rs 18,375</b>/g</span>
            </div>

            <!-- Theme Toggle Button -->
            <button type="button" class="icon-btn" id="btn-theme-toggle"
                    @click="toggleTheme()"
                    :title="theme === 'dark' ? 'Switch to Light Theme' : 'Switch to Dark Theme'"
                    aria-label="Toggle color theme">
                <i class="bi" :class="theme === 'dark' ? 'bi-sun' : 'bi-moon-stars'"
                   :style="theme === 'dark' ? 'color: var(--gold)' : 'color: var(--blue)'"></i>
            </button>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm" title="Switch to Inventory & Sales">
                <i class="bi bi-arrow-left-right"></i> Inventory
            </a>

            <div class="pd-user" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button type="button" class="pd-user-btn" @click="open = !open" :aria-expanded="open">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    <span style="font-size:13px;font-weight:600">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <i class="bi bi-chevron-down dim" style="font-size:11px"></i>
                </button>
                <div class="pd-menu" x-show="open" x-transition.opacity.duration.150ms x-cloak>
                    <div class="pd-menu-head">
                        <div style="font-weight:700">{{ auth()->user()->name ?? '' }}</div>
                        <div class="dim" style="font-size:12px">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                    <a href="{{ route('profile.show') }}"><i class="bi bi-person"></i> Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="danger"><i class="bi bi-box-arrow-right"></i> Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- ============ SHELL ============ -->
    <div class="pd-shell {{ $fullWidth ? 'is-full' : '' }}">

        @unless($fullWidth)
            <aside class="pd-side" aria-label="Section menu">
                @if($section === 'products')
                    @php
                        $cAll = \App\Models\ProductionProduct::count();
                        $cProd = \App\Models\ProductionProduct::where('status', 'in_production')->count();
                        $cQc = \App\Models\ProductionProduct::where('status', 'qc_review')->count();
                        $cDone = \App\Models\ProductionProduct::where('status', 'completed')->count();
                        $cMolds = \App\Models\MasterMold::count();
                    @endphp
                    <div class="pd-side-label">Jobs</div>
                    <a href="{{ route('production.products') }}" class="pd-side-link {{ !$qStatus ? 'is-active' : '' }}">
                        <i class="bi bi-grid"></i> All jobs <span class="count">{{ $cAll }}</span>
                    </a>
                    <a href="{{ route('production.products', ['status' => 'in_production']) }}" class="pd-side-link {{ $qStatus === 'in_production' ? 'is-active' : '' }}">
                        <i class="bi bi-hourglass-split"></i> In production <span class="count">{{ $cProd }}</span>
                    </a>
                    <a href="{{ route('production.products', ['status' => 'qc_review']) }}" class="pd-side-link {{ $qStatus === 'qc_review' ? 'is-active' : '' }}">
                        <i class="bi bi-shield-exclamation"></i> QC review <span class="count">{{ $cQc }}</span>
                    </a>
                    <a href="{{ route('production.products', ['status' => 'completed']) }}" class="pd-side-link {{ $qStatus === 'completed' ? 'is-active' : '' }}">
                        <i class="bi bi-patch-check"></i> Completed <span class="count">{{ $cDone }}</span>
                    </a>

                    <div class="pd-side-label" style="margin-top:10px">Tooling & Molds</div>
                    <a href="{{ route('production.molds') }}" class="pd-side-link">
                        <i class="bi bi-box-seam"></i> Master molds <span class="count">{{ $cMolds }}</span>
                    </a>

                    <div class="pd-side-label" style="margin-top:10px">Workshop</div>
                    <a href="{{ route('production.products', ['stage' => 1]) }}" class="pd-side-link"><i class="bi bi-bezier2"></i> CAD design</a>
                    <a href="{{ route('production.products', ['stage' => 2]) }}" class="pd-side-link"><i class="bi bi-printer"></i> 3D Print master</a>
                    <a href="{{ route('production.products', ['stage' => 3]) }}" class="pd-side-link"><i class="bi bi-box-seam"></i> Master mold</a>
                    <a href="{{ route('production.products', ['stage' => 9]) }}" class="pd-side-link"><i class="bi bi-fire"></i> Casting</a>
                    <a href="{{ route('production.products', ['stage' => 12]) }}" class="pd-side-link"><i class="bi bi-tools"></i> Bench work</a>
                    <a href="{{ route('production.products', ['stage' => 13]) }}" class="pd-side-link"><i class="bi bi-gem"></i> Stone setting</a>
                    <a href="{{ route('production.products', ['stage' => 14]) }}" class="pd-side-link"><i class="bi bi-stars"></i> Polishing</a>

                @elseif($section === 'molds')
                    @php
                        $cMolds = \App\Models\MasterMold::count();
                        $cMulti = \App\Models\MasterMold::where('cavity_count', '>', 1)->count();
                        $cRubber = \App\Models\MasterMold::where('mold_type', 'like', '%Rubber%')->count();
                        $cSilicone = \App\Models\MasterMold::where('mold_type', 'like', '%Silicone%')->count();
                    @endphp
                    <div class="pd-side-label">Master Molds</div>
                    <a href="{{ route('production.molds') }}" class="pd-side-link is-active">
                        <i class="bi bi-box-seam"></i> All master molds <span class="count">{{ $cMolds }}</span>
                    </a>
                    <a href="{{ route('production.products') }}" class="pd-side-link">
                        <i class="bi bi-gem"></i> Production jobs
                    </a>

                    <div class="pd-side-label" style="margin-top:14px">Design Capacity</div>
                    <div class="pd-side-link" style="color:var(--gold);cursor:default">
                        <i class="bi bi-layers"></i> Multi-design (2+) <span class="count">{{ $cMulti }}</span>
                    </div>
                    <div class="pd-side-link" style="cursor:default">
                        <i class="bi bi-square"></i> Single design <span class="count">{{ max(0, $cMolds - $cMulti) }}</span>
                    </div>

                    <div class="pd-side-label" style="margin-top:14px">Mold Materials</div>
                    <div class="pd-side-link" style="cursor:default">
                        <i class="bi bi-circle-fill" style="color:var(--amber);font-size:8px"></i> Natural rubber <span class="count">{{ $cRubber }}</span>
                    </div>
                    <div class="pd-side-link" style="cursor:default">
                        <i class="bi bi-circle-fill" style="color:var(--blue);font-size:8px"></i> High-temp silicone <span class="count">{{ $cSilicone }}</span>
                    </div>

                @elseif($section === 'expenses')
                    <div class="pd-side-label">Costing</div>
                    <a href="{{ route('production.expenses') }}" class="pd-side-link {{ !$qType ? 'is-active' : '' }}"><i class="bi bi-receipt"></i> All expenses</a>
                    <a href="{{ route('production.expenses', ['type' => 'labor']) }}" class="pd-side-link {{ $qType === 'labor' ? 'is-active' : '' }}"><i class="bi bi-person-badge"></i> Artisan labour</a>
                    <a href="{{ route('production.expenses', ['type' => 'consumable']) }}" class="pd-side-link {{ $qType === 'consumable' ? 'is-active' : '' }}"><i class="bi bi-droplet"></i> Consumables</a>
                    <a href="{{ route('production.expenses', ['type' => 'metal_loss']) }}" class="pd-side-link {{ $qType === 'metal_loss' ? 'is-active' : '' }}"><i class="bi bi-graph-down-arrow"></i> Metal loss</a>

                @elseif($section === 'vault')
                    <div class="pd-side-label">Vault</div>
                    <a href="{{ route('production.vault', ['tab' => 'bullion']) }}" class="pd-side-link {{ $qTab === 'bullion' ? 'is-active' : '' }}"><i class="bi bi-coin"></i> Bullion</a>
                    <a href="{{ route('production.vault', ['tab' => 'stones']) }}" class="pd-side-link {{ $qTab === 'stones' ? 'is-active' : '' }}"><i class="bi bi-gem"></i> Gemstones</a>
                    <a href="{{ route('production.vault', ['tab' => 'finished']) }}" class="pd-side-link {{ $qTab === 'finished' ? 'is-active' : '' }}"><i class="bi bi-box2-heart"></i> Finished pieces</a>

                @elseif($section === 'hr')
                    @php
                        $cStaff = \App\Models\User::where('role', 'staff')->count();
                        $cAttToday = \App\Models\Attendance::whereDate('date', now()->toDateString())->where('status', 'present')->count();
                        $cSalPending = \App\Models\Salary::where('payment_status', 'pending')->count();
                    @endphp
                    <div class="pd-side-label">HR Management</div>
                    <a href="{{ route('production.hr.staff') }}" class="pd-side-link {{ request()->routeIs('production.hr.staff*') ? 'is-active' : '' }}">
                        <i class="bi bi-people"></i> Staff & Artisans <span class="count">{{ $cStaff }}</span>
                    </a>
                    <a href="{{ route('production.hr.salary') }}" class="pd-side-link {{ request()->routeIs('production.hr.salary*') ? 'is-active' : '' }}">
                        <i class="bi bi-cash-stack"></i> Salary & Payroll <span class="count">{{ $cSalPending }}</span>
                    </a>
                    <a href="{{ route('production.hr.attendance') }}" class="pd-side-link {{ request()->routeIs('production.hr.attendance*') ? 'is-active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Attendance <span class="count">{{ $cAttToday }}</span>
                    </a>

                    <div class="pd-side-label" style="margin-top:14px">Quick Bench Actions</div>
                    <a href="{{ route('production.hr.attendance') }}" class="pd-side-link" style="color:var(--gold)">
                        <i class="bi bi-clock"></i> Daily Timecard
                    </a>
                    <a href="{{ route('production.hr.salary') }}" class="pd-side-link" style="color:var(--green)">
                        <i class="bi bi-calculator"></i> Run Payroll
                    </a>
                @endif

                <div class="pd-side-foot">
                    <span>v2.0</span>
                    <span class="chip green" style="height:20px"><span class="dot"></span>Online</span>
                </div>
            </aside>
        @endunless

        <main class="pd-main">
            {{ $slot }}
        </main>
    </div>

    <!-- Global Atelier Toast Notification System -->
    <div x-data="{
        open: false,
        msg: '',
        type: 'success',
        timer: null,
        show(payload) {
            if (!payload) return;
            let m = '';
            let t = 'success';
            if (typeof payload === 'string') {
                m = payload;
            } else if (Array.isArray(payload) && payload.length > 0) {
                const item = payload[0];
                if (typeof item === 'object' && item !== null) {
                    m = item.message || item.msg || item.text || '';
                    t = item.type || 'success';
                } else {
                    m = String(item);
                }
            } else if (typeof payload === 'object') {
                m = payload.message || payload.msg || payload.text || '';
                t = payload.type || 'success';
            }
            if (!m) return;
            this.msg = m;
            this.type = t || 'success';
            this.open = true;
            if (this.timer) clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.open = false; }, 4000);
        }
    }"
    @toast.window="show($event.detail)"
    @show-toast.window="show($event.detail)"
    @alert.window="show($event.detail)"
    @notify.window="show($event.detail)"
    class="toast"
    :class="type"
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-3"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-3"
    x-cloak
    style="z-index: 9999;"
    >
        <i class="bi" :class="{
            'bi-check-circle-fill': type === 'success',
            'bi-exclamation-triangle-fill': type === 'error' || type === 'danger',
            'bi-info-circle-fill': type === 'info' || type === 'primary',
            'bi-exclamation-circle-fill': type === 'warning'
        }"></i>
        <span x-text="msg" style="font-weight: 500"></span>
        <button type="button" @click="open = false" style="background:transparent;border:0;color:inherit;opacity:0.6;cursor:pointer;padding:0 0 0 8px;font-size:16px;line-height:1;margin-left:auto" aria-label="Close notification">
            <i class="bi bi-x"></i>
        </button>
    </div>

    <style>[x-cloak]{display:none!important}</style>
    @livewireScripts
    @stack('scripts')
</body>
</html>
