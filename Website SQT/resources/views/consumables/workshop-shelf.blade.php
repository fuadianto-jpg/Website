{{-- Hyper-Realistic 3D Black Steel Laboratory Cabinet (MR Chemie) --}}
@php($catalog = $catalog ?? collect(json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true)))
@php($shelfDescriptions = website_content('consumables', 'products', []))
@php($shelfImages = website_content('consumables', 'product_images', []))
@php($tier1Codes = ['MR 311-R', 'MR 62', 'MR 672 F', 'MR 70', 'MR 70 I'])
@php($tier2Codes = ['MR 72', 'MR 76 F', 'MR 76 S', 'MR 79', 'MR 85'])
@php($tiers = [
    ['label' => 'Tier 1 · Penetrant Testing', 'items' => collect($tier1Codes)->map(fn ($c) => $catalog->firstWhere('code', $c))->filter()->values()],
    ['label' => 'Tier 2 · Magnetic Particle & Cleaners', 'items' => collect($tier2Codes)->map(fn ($c) => $catalog->firstWhere('code', $c))->filter()->values()],
])

<div id="workshop-shelf-section" class="pt-3 sm:pt-4">
    <div class="mx-auto max-w-4xl px-2 sm:px-6">
        <div id="safety-cabinet" class="is-lit relative mx-auto">
            {{-- Top Matte Neutral Dark Gray Steel Roof Bevel --}}
            <div class="h-3.5 rounded-t-lg border border-b-0 border-neutral-600 shadow-sm" style="background: linear-gradient(180deg, #6b6b6b 0%, #4b4b4b 45%, #333333 100%);"></div>

            {{-- Main Cabinet Body --}}
            <div class="relative flex">
                {{-- Left Open 3D Dark Gray Steel Door Wing with Hinges & Inner Panel --}}
                <div class="hidden sm:flex w-11 shrink-0 flex-col justify-between border border-r-0 border-neutral-700 py-4 shadow-[-12px_10px_24px_rgba(0,0,0,0.22)]" style="background: linear-gradient(90deg, #262626 0%, #3d3d3d 22%, #525252 50%, #3d3d3d 85%, #262626 100%); transform: perspective(700px) rotateY(32deg); transform-origin: right center;">
                    <div class="mx-auto h-4 w-2 rounded-sm border border-zinc-600 bg-zinc-400 shadow-inner"></div>
                    <div class="mx-auto h-28 w-1 rounded-full bg-zinc-700/80 shadow-inner"></div>
                    <div class="mx-auto h-4 w-2 rounded-sm border border-zinc-600 bg-zinc-400 shadow-inner"></div>
                </div>

                {{-- Inner Open-Frame Cabinet Bay (Transparent Interior) --}}
                <div class="relative flex-1 border-[5px] border-neutral-700 bg-transparent">
                    {{-- Top Header Strip inside Cabinet --}}
                    <div class="relative z-20 flex flex-wrap items-center justify-between gap-1.5 border-b-2 border-neutral-600 px-2.5 py-1.5 sm:px-4 sm:py-2 shadow-md" style="background: linear-gradient(180deg, #4b4b4b 0%, #383838 65%, #262626 100%);">
                        <div class="flex items-center">
                            <div class="flex items-center select-none" aria-label="MR Chemie">
                                <img src="{{ asset('images/mr-chemie-logo-white.png') }}?v={{ @filemtime(public_path('images/mr-chemie-logo-white.png')) }}" alt="MR Chemie NDT Materials" class="h-5 w-auto sm:h-7 object-contain pointer-events-none">
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 sm:gap-2.5">
                            <button type="button" id="cabinet-light-toggle" aria-pressed="true" aria-label="Toggle cabinet light" class="flex items-center gap-1 sm:gap-1.5 rounded-full border border-neutral-500/80 bg-neutral-800/90 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-200 shadow-inner transition hover:border-amber-300/70">
                                <span id="cabinet-light-dot" class="h-1.5 w-1.5 sm:h-2 sm:w-2 rounded-full bg-amber-300 shadow-[0_0_8px_#fcd34d] transition-all"></span>
                                <span>Light</span>
                                <span id="cabinet-light-state" class="rounded bg-amber-400/20 px-1 sm:px-1.5 py-0.2 text-[8px] sm:text-[9px] text-amber-200">ON</span>
                            </button>
                            <span class="whitespace-nowrap rounded bg-red-800 px-1.5 py-0.5 sm:px-2.5 text-[8px] sm:text-[10px] font-bold uppercase tracking-wider text-white shadow-sm">Premium Aerosol</span>
                        </div>
                    </div>

                    {{-- 2 Shelf Tiers (5 cans each) --}}
                    <div class="divide-y-4 divide-neutral-700">
                        @foreach ($tiers as $tier)
                            <div class="cabinet-tier relative overflow-visible bg-transparent">
                                {{-- Recessed LED Strip + Downward Light Wash --}}
                                <div class="cabinet-led-bar pointer-events-none absolute inset-x-3 top-0 z-20 h-1 rounded-b-full transition-all duration-300"></div>
                                <div class="cabinet-light-wash pointer-events-none absolute inset-0 z-0 transition-opacity duration-300"></div>

                                {{-- Spray Cans Row (cans resting right on top of the black steel shelf) --}}
                                <div class="relative z-10 flex items-end justify-around gap-1 overflow-visible px-2 pt-1 pb-0 sm:px-3 sm:pt-2">
                                    @foreach ($tier['items'] as $product)
                                        @php($canImg = !empty($shelfImages[$product['code']]) ? route('consumable-product-image', $product['code']) : asset('images/mr-chemie/'.$product['image']).'?v='.@filemtime(public_path('images/mr-chemie/'.$product['image'])))
                                        @php($canDesc = $shelfDescriptions[$product['code']] ?? $product['description'])
                                        <button type="button"
                                            class="shelf-can-item group relative flex min-w-0 flex-1 flex-col items-center focus:outline-none"
                                            data-shelf-code="{{ $product['code'] }}"
                                            data-shelf-desc="{{ $canDesc }}"
                                            aria-label="Inspect {{ $product['code'] }}">
                                            {{-- Label tightly above the can cap --}}
                                            <span class="shelf-label relative z-40 -mb-2 sm:-mb-6 inline-block rounded border border-slate-300 bg-white/95 px-1.5 py-0.5 sm:px-2 text-[9px] sm:text-[11px] font-bold text-slate-800 shadow-sm transition-all duration-200">
                                                {{ $product['code'] }}
                                            </span>
                                            {{-- Large Spray Can resting cleanly on top of the black shelf --}}
                                            <div class="shelf-can-visual relative z-20 flex h-20 w-full items-end justify-center overflow-visible sm:h-52 md:h-56">
                                                <img loading="lazy"
                                                    src="{{ $canImg }}"
                                                    alt="{{ $product['code'] }}"
                                                    class="shelf-can-img h-full w-full object-contain object-bottom select-none pointer-events-none">
                                            </div>

                                        </button>
                                    @endforeach
                                </div>
                                {{-- Standalone Product Dialogs for Home page --}}
                                @foreach ($tier['items'] as $product)
                                    @php($shelfDesc = $shelfDescriptions[$product['code']] ?? $product['description'])
                                    @php($shelfImg = !empty($shelfImages[$product['code']]) ? route('consumable-product-image', $product['code']) : asset('images/mr-chemie/'.$product['image']).'?v='.@filemtime(public_path('images/mr-chemie/'.$product['image'])))
                                    @php($shelfDisplay = preg_match('/^MR\s+(.+)$/', $product['code'], $m) ? 'MR<sup class="text-[0.65em] font-semibold">&reg;</sup>'.e(str_replace(' ', '', $m[1])) : e($product['code']))
                                    <dialog data-shelf-dialog="{{ $product['code'] }}" class="product-dialog w-[min(92vw,48rem)] rounded-3xl border border-red-100 bg-white p-0 shadow-2xl m-auto">
                                        <div class="flex items-start justify-between gap-4 border-b border-red-100 bg-red-50 px-6 py-5 sm:px-8">
                                            <div>
                                                <p class="text-xs font-bold uppercase tracking-widest text-red-800">MR Chemie <span class="text-red-400">/</span> Premium Aerosol</p>
                                                <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{!! $shelfDisplay !!}</h3>
                                            </div>
                                            <form method="dialog"><button aria-label="Close product details" class="flex h-10 w-10 items-center justify-center rounded-full border border-red-200 bg-white text-2xl leading-none text-red-800 hover:bg-red-100">&times;</button></form>
                                        </div>
                                        <div class="grid gap-6 p-6 sm:grid-cols-2 sm:gap-8 sm:p-8">
                                            <div class="flex min-h-52 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-b from-slate-50 to-slate-100/80 p-5">
                                                <img loading="lazy" class="product-cutout-static h-56 w-full object-contain sm:h-64" src="{{ $shelfImg }}" alt="{{ $product['code'] }}">
                                            </div>
                                            <div class="flex flex-col justify-center">
                                                <h4 class="text-xs font-bold uppercase tracking-widest text-red-800">About this product</h4>
                                                <p class="mt-3 text-base leading-relaxed text-slate-700">{{ $shelfDesc }}</p>
                                                <div class="mt-6 border-t border-slate-200 pt-5">
                                                    <h4 class="text-xs font-bold uppercase tracking-widest text-red-800">Product documents</h4>
                                                    <p class="mt-2 text-sm text-slate-500">Download the available documents below.</p>
                                                    <div class="mt-4 space-y-2 text-sm">
                                                        @foreach ($product['documents'] ?? [] as $label => $url)
                                                            <a class="flex w-fit items-center gap-2 font-semibold text-red-800 underline underline-offset-4 hover:text-red-600" href="{{ $url }}" download><span>{{ $label }} <span class="font-normal">(PDF)</span></span><span aria-hidden="true">&darr;</span></a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </dialog>
                                @endforeach

                                {{-- Matte Neutral Dark Gray Steel Shelf Beam --}}
                                <div class="pointer-events-none relative z-30 mt-0">
                                    <div class="h-3.5 border-t border-neutral-500 shadow-[0_6px_14px_rgba(0,0,0,0.22)]" style="background: linear-gradient(180deg, #636363 0%, #4a4a4a 50%, #333333 100%);"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Right Open 3D Dark Gray Steel Door Wing with Hinges & Inner Panel --}}
                <div class="hidden sm:flex w-11 shrink-0 flex-col justify-between border border-l-0 border-neutral-700 py-4 shadow-[12px_10px_24px_rgba(0,0,0,0.22)]" style="background: linear-gradient(270deg, #262626 0%, #3d3d3d 22%, #525252 50%, #3d3d3d 85%, #262626 100%); transform: perspective(700px) rotateY(-32deg); transform-origin: left center;">
                    <div class="mx-auto h-4 w-2 rounded-sm border border-zinc-600 bg-zinc-400 shadow-inner"></div>
                    <div class="mx-auto h-28 w-1 rounded-full bg-zinc-700/80 shadow-inner"></div>
                    <div class="mx-auto h-4 w-2 rounded-sm border border-zinc-600 bg-zinc-400 shadow-inner"></div>
                </div>
            </div>

            {{-- Cabinet Bottom Dark Gray Frame --}}
            <div class="h-3.5 rounded-b-lg border border-t-0 border-neutral-700 shadow-lg" style="background: linear-gradient(180deg, #4b4b4b 0%, #383838 60%, #262626 100%);"></div>
        </div>

        {{-- Live Info Bar --}}
        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 px-1 text-xs">
            <p id="shelf-active-info" class="text-slate-600">
                <span class="font-bold text-slate-900">Tip:</span> Hover or swipe a can to lift it from the cabinet, then click for specs &amp; SDS.
            </p>
        </div>
    </div>
</div>

<style>
    @keyframes shelfCanSway {
        0%, 100% { transform: translateY(-6px) scale(1.03) rotate(-1.5deg); }
        50% { transform: translateY(-9px) scale(1.04) rotate(1.5deg); }
    }

    .shelf-can-visual {
        transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1);
        transform-origin: bottom center;
    }
    .shelf-can-img {
        transform: scale(1.38) translateY(3px);
        transform-origin: bottom center;
    }
    @media (min-width: 640px) {
        .shelf-can-img {
            transform: scale(1.38) translateY(7px);
        }
    }

    .shelf-can-item:hover .shelf-can-visual,
    .shelf-can-item:focus-visible .shelf-can-visual {
        animation: shelfCanSway 2.1s ease-in-out infinite;
        z-index: 30;
    }

    .shelf-label {
        opacity: 0;
        transform: translateY(4px);
        pointer-events: none;
    }

    .shelf-can-item:hover .shelf-label,
    .shelf-can-item:focus-visible .shelf-label {
        opacity: 1;
        background-color: #991b1b;
        border-color: #991b1b;
        color: #ffffff;
        transform: translateY(-5px);
        z-index: 50;
    }

    /* Cabinet LED Light States */
    .cabinet-led-bar {
        background: #3f3f46;
        box-shadow: none;
    }
    .cabinet-light-wash {
        opacity: 0;
        background: radial-gradient(ellipse 92% 90% at 50% 0%, rgba(253, 224, 71, 0.16) 0%, rgba(254, 215, 170, 0.12) 48%, rgba(255, 255, 255, 0) 100%);
    }
    #safety-cabinet .shelf-can-visual img {
        transition: filter 300ms ease;
        filter: brightness(0.88) contrast(0.98);
    }
    #safety-cabinet.is-lit .cabinet-led-bar {
        background: linear-gradient(90deg, #fde68a 0%, #fef3c7 50%, #fde68a 100%);
        box-shadow: 0 2px 10px 2px rgba(251, 191, 36, 0.35), 0 1px 3px rgba(254, 243, 199, 0.65);
    }
    #safety-cabinet.is-lit .cabinet-light-wash {
        opacity: 1;
    }
    #safety-cabinet.is-lit .shelf-can-visual img {
        filter: brightness(1.01) sepia(0.05) saturate(1.03);
    }
    dialog.product-dialog.is-staging {
        background: transparent;
        box-shadow: none;
        transition: background-color 280ms ease, box-shadow 280ms ease;
    }
    dialog.product-dialog.is-staging > div,
    dialog.product-dialog.is-staging::backdrop {
        opacity: 0;
        transition: opacity 280ms ease;
    }
    dialog.product-dialog.is-revealing {
        background: #ffffff;
        box-shadow: 0 20px 60px #0005;
    }
    dialog.product-dialog.is-revealing > div,
    dialog.product-dialog.is-revealing::backdrop {
        opacity: 1;
    }
</style>

<script>
(() => {
    const rack = document.getElementById('safety-cabinet');
    const infoEl = document.getElementById('shelf-active-info');
    if (!rack) return;

    const lightBtn = document.getElementById('cabinet-light-toggle');
    const lightDot = document.getElementById('cabinet-light-dot');
    const lightState = document.getElementById('cabinet-light-state');
    lightBtn?.addEventListener('click', () => {
        const isLit = rack.classList.toggle('is-lit');
        lightBtn.setAttribute('aria-pressed', String(isLit));
        if (lightState) {
            lightState.textContent = isLit ? 'ON' : 'OFF';
            lightState.className = isLit
                ? 'rounded bg-amber-400/20 px-1.5 py-0.2 text-[9px] text-amber-200'
                : 'rounded bg-neutral-700 px-1.5 py-0.2 text-[9px] text-neutral-400';
        }
        if (lightDot) {
            lightDot.className = isLit
                ? 'h-2 w-2 rounded-full bg-amber-300 shadow-[0_0_8px_#fcd34d] transition-all'
                : 'h-2 w-2 rounded-full bg-neutral-500 transition-all';
        }
        lightBtn.className = isLit
            ? 'flex items-center gap-1.5 rounded-full border border-neutral-500/80 bg-neutral-800/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-200 shadow-inner transition hover:border-amber-300/70'
            : 'flex items-center gap-1.5 rounded-full border border-neutral-600 bg-neutral-800/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-neutral-400 shadow-inner transition hover:border-neutral-400';
    });

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const openWithSharedTransition = (can) => {
        const trigger = document.querySelector(`[data-product-code="${CSS.escape(can.dataset.shelfCode)}"]`);
        const dialog = trigger?.closest('.product-card')?.querySelector('dialog.product-dialog')
            || rack.querySelector(`dialog[data-shelf-dialog="${CSS.escape(can.dataset.shelfCode)}"]`);
        if (!dialog) return;
        const sourceImg = can.querySelector('.shelf-can-visual img');
        const targetImg = dialog.querySelector('.product-cutout-static');

        if (!sourceImg || !targetImg || reducedMotion.matches) {
            dialog.showModal();
            return;
        }

        const sourceRect = sourceImg.getBoundingClientRect();

        // Stage dialog transparently so only the flying can is visible first
        dialog.classList.add('is-staging');
        dialog.classList.remove('is-revealing');
        targetImg.style.opacity = '0';
        dialog.showModal();

        requestAnimationFrame(() => {
            const targetRect = targetImg.getBoundingClientRect();
            if (!targetRect.width || !targetRect.height) {
                dialog.classList.remove('is-staging', 'is-revealing');
                targetImg.style.opacity = '1';
                return;
            }

            const flyer = document.createElement('img');
            flyer.src = sourceImg.currentSrc || sourceImg.src;
            flyer.alt = '';
            Object.assign(flyer.style, {
                position: 'fixed',
                left: `${sourceRect.left}px`,
                top: `${sourceRect.top}px`,
                width: `${sourceRect.width}px`,
                height: `${sourceRect.height}px`,
                objectFit: 'contain',
                zIndex: '99999',
                pointerEvents: 'none',
                filter: 'drop-shadow(0 20px 24px rgba(15, 23, 42, 0.35))',
                transition: 'left 650ms cubic-bezier(0.22, 1, 0.36, 1), top 650ms cubic-bezier(0.22, 1, 0.36, 1), width 650ms cubic-bezier(0.22, 1, 0.36, 1), height 650ms cubic-bezier(0.22, 1, 0.36, 1), filter 650ms ease',
            });
            dialog.appendChild(flyer);

            // Force layout then fly can first, followed by popup fade-in (260ms delay)
            void flyer.offsetWidth;
            Object.assign(flyer.style, {
                left: `${targetRect.left}px`,
                top: `${targetRect.top}px`,
                width: `${targetRect.width}px`,
                height: `${targetRect.height}px`,
                filter: 'drop-shadow(0 12px 16px rgba(15, 23, 42, 0.18))',
            });
            dialog.classList.add('is-revealing');

            let cleaned = false;
            const cleanup = () => {
                if (cleaned) return;
                cleaned = true;
                targetImg.style.opacity = '1';
                dialog.classList.remove('is-staging', 'is-revealing');
                flyer.remove();
            };
            flyer.addEventListener('transitionend', cleanup, { once: true });
            setTimeout(cleanup, 700);
        });
    };

    rack.querySelectorAll('.shelf-can-item').forEach((can) => {
        const updateInfo = () => {
            if (infoEl) {
                infoEl.innerHTML = `<span class="font-bold text-red-800">${can.dataset.shelfCode}</span> <span class="text-slate-400">·</span> <span class="text-slate-700">${can.dataset.shelfDesc}</span>`;
            }
        };
        can.addEventListener('mouseenter', updateInfo);
        can.addEventListener('focus', updateInfo);
        can.addEventListener('click', () => openWithSharedTransition(can));
    });
})();
</script>
