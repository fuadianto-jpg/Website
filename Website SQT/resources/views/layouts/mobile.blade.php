<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <!-- Responsive meta tag for mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $appName = settings('app_name', 'CertiNDT');
        $appLogo = settings('app_logo');
    @endphp

    <title>{{ $appName }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
                        "primary": "#5d5f5f",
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
                        "outline-variant": "#c4c7c8",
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
                        "secondary": "#0060ac",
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

        /* Mobile Specific Overrides */
        body {
            -webkit-tap-highlight-color: transparent;
            overscroll-behavior-y: none; /* Prevent pull-to-refresh on mobile if custom scrolling */
            padding-bottom: 70px; /* Space for bottom nav */
        }
        
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* Bottom Sheet Animation */
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .slide-up {
            animation: slideUp 0.3s ease-out forwards;
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @yield('styles')
</head>
<body class="bg-surface text-on-surface font-body-md antialiased">
    
    <!-- Top Header -->
    <header class="bg-white shadow-sm sticky top-0 z-40 px-4 py-3 flex justify-between items-center">
        <div class="flex items-center gap-2">
            @if($appLogo)
                <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="h-8 w-auto">
            @else
                <div class="h-8 w-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">
                    {{ substr($appName, 0, 1) }}
                </div>
            @endif
            <span class="font-bold text-gray-800 tracking-tight">{{ $appName }}</span>
        </div>
        
        <div class="flex items-center gap-3">
            <button class="relative p-2 text-gray-500 hover:text-gray-700 focus:outline-none transition-colors">
                <span class="material-icons-outlined">notifications</span>
                <span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
            </button>
            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold overflow-hidden shadow-sm">
                @if(Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" class="w-full h-full object-cover">
                @else
                    {{ substr(Auth::user()->name, 0, 1) }}
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="w-full relative z-10 p-4">
        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 z-50 shadow-[0_-2px_12px_rgba(0,0,0,0.08)]">
        <div class="flex justify-around items-stretch h-16 max-w-lg mx-auto">
            {{-- Home --}}
            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center justify-center flex-1 gap-0.5 transition-colors
                      {{ request()->routeIs('dashboard') ? 'text-secondary' : 'text-gray-400 hover:text-gray-700' }}">
                <span class="material-symbols-outlined text-[22px]">home</span>
                <span class="text-[10px] font-semibold">Home</span>
            </a>

            {{-- Dokumen --}}
            <button type="button" onclick="document.getElementById('step-1')?.scrollIntoView({behavior:'smooth'}); setTimeout(() => { if(!document.getElementById('step-1-content').classList.contains('open')) toggleStep('step-1'); }, 300);"
                class="flex flex-col items-center justify-center flex-1 gap-0.5 text-gray-400 hover:text-gray-700 transition-colors">
                <span class="material-symbols-outlined text-[22px]">fact_check</span>
                <span class="text-[10px] font-semibold text-center leading-tight">Document</span>
            </button>

            {{-- Pembayaran --}}
            <button type="button" onclick="document.getElementById('step-2')?.scrollIntoView({behavior:'smooth'}); setTimeout(() => { if(!document.getElementById('step-2-content').classList.contains('open')) toggleStep('step-2'); }, 300);"
                class="flex flex-col items-center justify-center flex-1 gap-0.5 text-gray-400 hover:text-gray-700 transition-colors">
                <span class="material-symbols-outlined text-[22px]">payments</span>
                <span class="text-[10px] font-semibold text-center leading-tight">Payment</span>
            </button>

            {{-- Akun Profil --}}
            <button type="button" onclick="document.getElementById('step-0')?.scrollIntoView({behavior:'smooth'}); setTimeout(() => { if(!document.getElementById('step-0-content').classList.contains('open')) toggleStep('step-0'); }, 300);"
               class="flex flex-col items-center justify-center flex-1 gap-0.5 text-gray-400 hover:text-gray-700 transition-colors">
                <span class="material-symbols-outlined text-[22px]">person</span>
                <span class="text-[10px] font-semibold text-center leading-tight">Account</span>
            </button>
        </div>
    </nav>
    
    <!-- Scripts -->
    @yield('scripts')
</body>
</html>
