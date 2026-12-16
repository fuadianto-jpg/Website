<!doctype html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | PT Sarana Quality Teknik</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sqt.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        .site-highlights :is(#home-nav, #training-nav, #catalogue-navigation, #equipment-nav, #contact-nav, #calibration-nav) a { color: #334155; font-size: .8125rem; }
        .site-highlights :is(#home-nav, #training-nav, #catalogue-navigation, #equipment-nav, #contact-nav, #calibration-nav) a[aria-current="location"]::before { background: #e2e8f0; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900 font-['Inter',sans-serif]">
    <header id="public-header" class="sticky top-0 z-50 border-b border-gray-100 bg-white">
        <div class="public-header-inner mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-5 py-3 sm:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 sm:gap-3 font-bold tracking-tight text-sm sm:text-lg">
                <img src="{{ asset('images/logo-sqt.png') }}" alt="" class="h-10 w-10 shrink-0 object-contain">
                <span class="flex flex-col leading-tight"><span>PT Sarana Quality Teknik</span><span class="mt-0.5 text-xs font-medium tracking-normal text-slate-500">NDT Precision You Can Trust</span></span>
            </a>
            <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="public-navigation" class="ml-auto rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 md:hidden">Menu <span aria-hidden="true">☰</span></button>
            <nav id="public-navigation" aria-label="Main navigation" class="order-last hidden w-full flex-col gap-1 text-sm font-semibold uppercase tracking-wide text-gray-600 md:flex md:flex-row md:flex-wrap md:gap-x-4 xl:order-none xl:w-auto">
                @foreach (['home' => 'Home', 'training' => 'Training', 'consumables.index' => 'Consumables', 'equipment' => 'Equipment', 'calibration' => 'Calibration', 'contact' => 'Contact Us'] as $page => $label)
                    <a href="{{ route($page) }}" @if(request()->routeIs($page)) aria-current="page" @endif
                       class="rounded px-3 py-2.5 xl:px-2 {{ request()->routeIs($page) ? 'bg-slate-100 text-slate-900' : 'hover:bg-slate-50 hover:text-slate-900' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <button id="public-login" type="button" onclick="document.getElementById('dashboard-selector').showModal()" aria-haspopup="dialog" class="rounded px-3 sm:px-5 py-2.5 text-xs sm:text-sm uppercase font-semibold text-white bg-slate-700 hover:bg-slate-800">{{ auth()->check() ? 'Dashboard' : 'Login' }}</button>
        </div>
    </header>
    <script>
        (() => {
            const header = document.getElementById('public-header');
            const toggle = document.getElementById('mobile-menu-toggle');
            const navigation = document.getElementById('public-navigation');
            toggle.addEventListener('click', () => {
                const open = toggle.getAttribute('aria-expanded') !== 'true';
                toggle.setAttribute('aria-expanded', String(open));
                navigation.classList.toggle('hidden', !open);
                navigation.classList.toggle('flex', open);
            });
            const updateHeaderHeight = () => document.documentElement.style.setProperty('--public-header-height', `${header.getBoundingClientRect().height}px`);
            updateHeaderHeight();
            if (window.ResizeObserver) new ResizeObserver(updateHeaderHeight).observe(header);
            else window.addEventListener('resize', updateHeaderHeight);
        })();
    </script>
    <dialog id="dashboard-selector" aria-labelledby="dashboard-selector-title" class="w-11/12 max-w-lg rounded-2xl border-0 p-0 shadow-xl backdrop:bg-slate-900/60">
        <div class="p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">PT Sarana Quality Teknik</p><h2 id="dashboard-selector-title" class="mt-2 text-2xl font-bold text-slate-900">Pilih dashboard</h2></div><form method="dialog"><button aria-label="Tutup" class="rounded-full px-3 py-1 text-2xl text-slate-600 hover:bg-slate-100">&times;</button></form></div>
            <p class="mt-3 text-sm text-slate-600">Pilih bagian yang ingin Anda akses. Silakan masuk jika belum login.</p>
            <div class="mt-6 grid gap-3">
                @php($localAccess = app()->environment('local') && config('app.local_dashboard_access') && in_array(request()->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true))
                @foreach (['training' => ['Training', 'blue'], 'consumables' => ['Consumable', 'red'], 'equipment' => ['Equipment', 'slate'], 'calibration' => ['Calibration', 'emerald'], 'contact' => ['Contact Us & Team', 'orange']] as $section => [$label, $color])
                    @php($classes = ['blue' => 'border-blue-100 bg-blue-50 text-blue-900 hover:bg-blue-100', 'red' => 'border-red-100 bg-red-50 text-red-900 hover:bg-red-100', 'slate' => 'border-slate-100 bg-slate-50 text-slate-900 hover:bg-slate-100', 'emerald' => 'border-emerald-100 bg-emerald-50 text-emerald-900 hover:bg-emerald-100', 'orange' => 'border-orange-100 bg-orange-50 text-orange-900 hover:bg-orange-100'][$color])
                    @if($localAccess)
                        <form method="POST" action="{{ route('local-dashboard', $section) }}">@csrf<button class="w-full rounded-xl border px-5 py-4 text-left font-semibold {{ $classes }}">{{ $label }} <span class="float-right">&rarr;</span></button></form>
                    @else
                        <a href="{{ $section === 'training' ? route('dashboard') : ($section === 'contact' ? route('team.edit') : route('website-content.edit', $section)) }}" class="rounded-xl border px-5 py-4 font-semibold {{ $classes }}">{{ $label }} <span class="float-right">&rarr;</span></a>
                    @endif
                @endforeach
            </div>
        </div>
    </dialog>
    <main class="site-highlights flex-1 {{ request()->routeIs('consumables.*') ? 'highlight-red' : (request()->routeIs('calibration') ? 'highlight-green' : (request()->routeIs('equipment') ? 'highlight-gray' : (request()->routeIs('contact') ? 'highlight-orange' : 'highlight-blue'))) }} {{ request()->routeIs('home', 'training', 'contact') ? '' : (request()->routeIs('calibration') ? 'bg-white' : 'bg-white bg-dots') }}">@yield('content')</main>
    <script>
        document.querySelectorAll('#home-nav, #training-nav, #catalogue-navigation, #equipment-nav, #contact-nav, #calibration-nav').forEach((nav) => {
            const links = [...nav.querySelectorAll('a[href^="#"]')].filter((link) => document.getElementById(link.getAttribute('href').slice(1)));
            if (!links.length) return;
            let selected = null;
            let scrollTimer;
            const setActive = (active) => links.forEach((link) => { if (link === active) link.setAttribute('aria-current', 'location'); else link.removeAttribute('aria-current'); });
            const update = () => {
                if (selected) return;
                const threshold = nav.getBoundingClientRect().bottom + 50;
                let active = null, closest = -Infinity;
                links.forEach((link) => { const top = document.getElementById(link.hash.slice(1)).getBoundingClientRect().top; if (top <= threshold && top > closest) { closest = top; active = link; } });
                if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) active = links.reduce((last, link) => document.getElementById(link.hash.slice(1)).offsetTop > document.getElementById(last.hash.slice(1)).offsetTop ? link : last, links[0]);
                setActive(active);
            };
            links.forEach((link) => link.addEventListener('click', () => { selected = link; setActive(link); clearTimeout(scrollTimer); scrollTimer = setTimeout(() => { selected = null; update(); }, 1200); }));
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        });
    </script>
    <footer class="border-t border-slate-200 px-6 py-6 text-center text-sm text-slate-600">&copy; {{ date('Y') }} PT Sarana Quality Teknik · Balikpapan</footer>
</body>
</html>
