<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Dashboard') · PT Sarana Quality Teknik</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-fixed-dim": "#a4c9ff",
                        "tertiary-fixed": "#d3e4fe",
                        "on-primary-container": "#747676",
                        "secondary-container": "#68abff",
                        "tertiary-fixed-dim": "#b7c8e1",
                        "inverse-on-surface": "#eef1f3",
                        "on-primary": "#ffffff",
                        "on-background": "#181c1e",
                        "primary": "{{ (request()->routeIs('equipment-catalog.*') || (request()->routeIs('website-content.*') && request()->route('section') === 'equipment')) ? '#334155' : (request()->routeIs('website-content.*') && request()->route('section') === 'calibration' ? '#4d7c0f' : (request()->routeIs('team.*') ? '#c2410c' : ((request()->routeIs('consumables.*') || (request()->routeIs('website-content.*') && request()->route('section') === 'consumables')) ? '#991b1b' : '#0054a6'))) }}",
                        "surface-container-low": "#f1f4f6",
                        "surface-bright": "#f7fafc",
                        "on-primary-fixed-variant": "#454747",
                        "on-surface": "#181c1e",
                        "on-error-container": "#93000a",
                        "outline": "#747878",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed": "#001c39",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#0b1c30",
                        "on-secondary-fixed-variant": "#004883",
                        "outline-variant": "#dbe5f2",
                        "surface-tint": "#5d5f5f",
                        "on-tertiary-fixed-variant": "#38485d",
                        "on-primary-fixed": "#1a1c1c",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "primary-fixed-dim": "#c6c6c7",
                        "on-surface-variant": "#444748",
                        "inverse-surface": "#2d3133",
                        "background": "#f7fafc",
                        "surface-container": "#ebeef0",
                        "tertiary-container": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "secondary": "{{ (request()->routeIs('equipment-catalog.*') || (request()->routeIs('website-content.*') && request()->route('section') === 'equipment')) ? '#475569' : (request()->routeIs('website-content.*') && request()->route('section') === 'calibration' ? '#4d7c0f' : (request()->routeIs('team.*') ? '#c2410c' : ((request()->routeIs('consumables.*') || (request()->routeIs('website-content.*') && request()->route('section') === 'consumables')) ? '#b91c1c' : '#0054a6'))) }}",
                        "on-tertiary": "#ffffff",
                        "surface-dim": "#d7dadc",
                        "on-secondary-container": "#003e73",
                        "tertiary": "#505f76",
                        "on-secondary": "#ffffff",
                        "secondary-fixed": "#d4e3ff",
                        "inverse-primary": "#c6c6c7",
                        "surface": "#f7fafc",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-container": "#67778e",
                        "primary-fixed": "#e2e2e2",
                        "primary-container": "#ffffff",
                        "surface-container-high": "#e5e9eb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "xl": "32px",
                        "sm": "8px",
                        "sidebar-width": "260px",
                        "base": "4px",
                        "lg": "24px",
                        "xs": "4px",
                        "md": "16px",
                        "container-max": "1440px"
                    },
                    "fontFamily": {
                        "display-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-md-mobile": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal; font-style: normal; font-size: 24px;
            line-height: 1; letter-spacing: normal; text-transform: none;
            display: inline-block; white-space: nowrap; word-wrap: normal;
            direction: ltr; -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        body{color:#15233b;background:#f7f9fc}
        .dashboard-sidebar{width:260px;flex:none;box-shadow:8px 0 30px rgba(15,23,42,.06)}
        .dashboard-sidebar nav a{transition:background .18s ease,color .18s ease}
        .dashboard-sidebar nav a:hover{background:rgba(255,255,255,.15)}
        .dashboard-brand-logo{width:45px;height:45px;object-fit:contain;background:#fff;border-radius:12px;padding:4px;flex:none}
        .dashboard-brand-name{font-size:15px;line-height:1.25;font-weight:700;color:#fff}
        .dashboard-topbar{border-color:#e5edf7;box-shadow:0 3px 15px rgba(15,23,42,.025)}
        .dashboard-main{background-color:#f8fafc;background-image:radial-gradient(#cbdcf0 .8px,transparent .8px);background-size:24px 24px}
        .dashboard-main :is(.bg-white,.bg-surface-container-lowest){box-shadow:0 6px 24px rgba(15,42,80,.045)}
        .dashboard-main :is(input:not([type=checkbox]):not([type=radio]):not([type=file]),select,textarea){border-color:#cbd9eb;border-radius:8px;max-width:100%}
        .dashboard-main :is(input,select,textarea):focus{border-color:#5598e2;outline-color:#5598e2}
        .dashboard-main table{min-width:560px}.dashboard-main th{font-weight:600}
        .dashboard-main h1{font-weight:750;letter-spacing:-.03em}
        .dashboard-menu-toggle,.dashboard-sidebar-close{display:none}
        .dashboard-scrim{display:none}
        @media(max-width:767px){
            .dashboard-menu-toggle,.dashboard-sidebar-close{display:inline-flex;align-items:center;justify-content:center}
            .dashboard-sidebar{display:flex!important;position:fixed!important;z-index:100;left:0;top:0;height:100dvh;transform:translateX(-105%);transition:transform .2s ease}
            body.dashboard-nav-open .dashboard-sidebar{transform:translateX(0)}
            body.dashboard-nav-open .dashboard-scrim{display:block;position:fixed;inset:0;z-index:90;background:rgba(15,23,42,.55)}
            .dashboard-topbar{padding-left:16px;padding-right:16px}.dashboard-main{padding:20px 16px}
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen flex">

@if(Auth::user()->hasRole(['Superadmin', 'Admin Website', 'Admin Training', 'Admin Keuangan']))
    <!-- Admin Sidebar -->
    <div class="dashboard-scrim" data-dashboard-close aria-hidden="true"></div>
    <aside id="dashboard-sidebar" class="dashboard-sidebar bg-primary text-white border-r border-white/10 flex flex-col hidden md:flex sticky top-0 h-screen overflow-y-auto" aria-label="Dashboard navigation">
        <div class="p-lg border-b border-white/10">
            <div class="flex items-start justify-between gap-2"><a class="flex items-center space-x-sm" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo-sqt.png') }}" alt="SQT" class="dashboard-brand-logo">
                <div class="flex flex-col">
                    <span class="dashboard-brand-name">PT Sarana<br>Quality Teknik</span>
                    <span class="font-label-sm text-[10px] text-white/70 mt-1">@yield('workspace', 'Training Dashboard')</span>
                </div>
            </a><button type="button" data-dashboard-close class="dashboard-sidebar-close text-white/80" aria-label="Close menu"><span class="material-symbols-outlined">close</span></button></div>
        </div>
        <nav class="flex-grow py-md px-sm space-y-1">
            @hasSection('workspace-navigation')
                @yield('workspace-navigation')
            @else
            <a href="{{ route('dashboard') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">dashboard</span> Dashboard
            </a>
            @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training']))
            <a href="{{ route('admin.participants.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.participants.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">manage_accounts</span> Participants
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training', 'Admin Keuangan']))
            <a href="{{ route('admin.verifications.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.verifications.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">fact_check</span> Verifications
            </a>
            @endif
            @if(Auth::user()->hasAnyRole(['Superadmin', 'Admin Training']))
            <a href="{{ route('admin.batches.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.batches.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">group</span> Batches
            </a>
            <a href="{{ route('admin.alumni-gallery.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.alumni-gallery.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md"><span class="material-symbols-outlined mr-3 text-[20px]">photo_library</span> Alumni Gallery</a>
            <a href="{{ route('admin.graduations.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.graduations.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">workspace_premium</span> Certificates
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center px-md py-sm rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-white/20 text-white font-semibold' : 'text-white/70 hover:bg-white/10 hover:text-white' }} transition-colors font-label-md">
                <span class="material-symbols-outlined mr-3 text-[20px]">settings</span> Settings
            </a>
            @endif
            @endif
        </nav>
        <div class="p-md border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full px-md py-sm rounded-lg text-white/70 hover:bg-white/10 hover:text-white transition-colors font-label-md text-left">
                    <span class="material-symbols-outlined mr-3 text-[20px]">logout</span> Logout
                </button>
            </form>
        </div>
    </aside>
@endif

<div class="flex-grow flex flex-col min-h-screen min-w-0">
    <!-- Top Nav -->
    <header class="dashboard-topbar h-16 bg-surface-container-lowest border-b border-outline-variant flex items-center justify-between px-lg sticky top-0 z-40">
        <div class="flex items-center">
            @if(Auth::user()->hasRole('Participant'))
                <a class="flex items-center space-x-sm" href="{{ route('dashboard') }}">
                    @if(settings('app_logo'))
                        <img src="{{ asset('storage/' . settings('app_logo')) }}" alt="Logo" class="w-10 h-10 object-contain">
                    @else
                        <div class="w-10 h-10 bg-secondary rounded-lg flex items-center justify-center text-on-secondary font-bold text-lg">
                            {{ substr(settings('app_name', 'CertiNDT'), 0, 1) }}
                        </div>
                    @endif
                    <span class="font-headline-sm text-primary leading-none text-xl font-bold">{{ settings('app_name', 'CertiNDT') }}</span>
                </a>
            @else
                <!-- Mobile menu button for admin -->
                <button type="button" class="dashboard-menu-toggle text-on-surface-variant mr-4" aria-label="Open dashboard menu" aria-controls="dashboard-sidebar" aria-expanded="false">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="text-on-surface-variant font-label-md uppercase tracking-wider hidden sm:block">
                    {{ Auth::user()->roles->pluck('name')->first() }}
                </div>
            @endif
        </div>
        <div class="flex items-center space-x-md">
            <a href="{{ route('home') }}" class="hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:underline"><span class="material-symbols-outlined text-[18px]">open_in_new</span> View website</a>
            @if(Auth::user()->hasRole('Participant'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-on-surface-variant hover:text-primary transition-colors text-sm font-label-md uppercase">Logout</button>
                </form>
            @endif
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-primary font-bold">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <span class="font-label-md text-on-surface hidden sm:block">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="dashboard-main flex-grow p-lg w-full">
        <div class="max-w-container-max mx-auto w-full">
        @yield('content')
        </div>
    </main>
</div>

<script>
(() => {
    const open = document.querySelector('.dashboard-menu-toggle'), sidebar = document.getElementById('dashboard-sidebar');
    if (!open || !sidebar) return;
    const setOpen = value => { document.body.classList.toggle('dashboard-nav-open', value); open.setAttribute('aria-expanded', String(value)); };
    open.addEventListener('click', () => setOpen(!document.body.classList.contains('dashboard-nav-open')));
    document.querySelectorAll('[data-dashboard-close]').forEach(el => el.addEventListener('click', () => { setOpen(false); open.focus(); }));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && document.body.classList.contains('dashboard-nav-open')) { setOpen(false); open.focus(); } });
    window.addEventListener('resize', () => { if (window.innerWidth >= 768) setOpen(false); });
})();
</script>
</body>
</html>
