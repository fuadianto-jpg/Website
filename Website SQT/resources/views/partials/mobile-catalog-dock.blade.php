{{-- Mobile Floating Bottom Navigation Bar, Saved Favorites Bottom Sheet, & Toast Snackbar --}}
<nav id="mobile-floating-nav" aria-label="Mobile quick navigation" class="fixed inset-x-4 bottom-4 z-50 mx-auto flex max-w-md items-center justify-around rounded-full border border-slate-200/80 bg-white/85 px-2 py-2 shadow-xl backdrop-blur-xl md:hidden">
    <a href="{{ route('home') }}" class="flex flex-col items-center gap-0.5 rounded-full px-3.5 py-1.5 text-[11px] font-semibold transition {{ request()->routeIs('home') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
        <span>Home</span>
    </a>
    <a href="{{ route('consumables.index') }}" class="flex flex-col items-center gap-0.5 rounded-full px-3.5 py-1.5 text-[11px] font-semibold transition {{ request()->routeIs('consumables.*') ? 'bg-red-800 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6v4l3 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9l3-3V3z"/></svg>
        <span>Consumables</span>
    </a>
    <a href="{{ route('equipment') }}" class="flex flex-col items-center gap-0.5 rounded-full px-3.5 py-1.5 text-[11px] font-semibold transition {{ request()->routeIs('equipment') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7zm4 3h8m-8 4h5"/></svg>
        <span>Equipment</span>
    </a>
    <button type="button" id="mobile-saved-trigger" aria-haspopup="dialog" class="relative flex flex-col items-center gap-0.5 rounded-full px-3.5 py-1.5 text-[11px] font-semibold text-slate-600 transition hover:text-slate-900">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
        <span>Saved</span>
        <span id="mobile-saved-badge" hidden class="absolute right-2 top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">0</span>
    </button>
</nav>

{{-- Saved Favorites Bottom Sheet --}}
<dialog id="mobile-saved-sheet" aria-labelledby="mobile-saved-title" class="mobile-bottom-sheet m-0 mt-auto w-full max-w-none rounded-t-3xl border-0 bg-white p-0 shadow-2xl md:m-auto md:max-w-lg md:rounded-2xl">
    <div class="flex justify-center pt-3 pb-1 md:hidden"><span class="h-1.5 w-10 rounded-full bg-slate-300"></span></div>
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Shortlist</p>
            <h3 id="mobile-saved-title" class="text-xl font-bold text-slate-900">Saved Products</h3>
        </div>
        <form method="dialog"><button aria-label="Close saved products" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-xl text-slate-700">&times;</button></form>
    </div>
    <div id="mobile-saved-list" class="max-h-[55vh] space-y-3 overflow-y-auto p-5"></div>
    <div id="mobile-saved-empty" class="px-6 py-10 text-center" hidden>
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
        </div>
        <p class="mt-4 font-semibold text-slate-900">No saved products yet</p>
        <p class="mt-1 text-sm text-slate-500">Tap the heart icon on any product card to save it for quick comparison or enquiry.</p>
    </div>
    <div class="flex items-center gap-3 border-t border-slate-100 px-5 py-4">
        <button type="button" id="mobile-saved-clear" class="rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700">Clear</button>
        <a href="{{ route('contact') }}" class="flex-1 rounded-full bg-slate-900 px-5 py-2.5 text-center text-sm font-semibold text-white">Enquire All &rarr;</a>
    </div>
</dialog>

{{-- Snackbar / Toast --}}
<div id="catalog-toast" role="status" aria-live="polite" hidden class="fixed bottom-24 left-1/2 z-50 flex -translate-x-1/2 items-center gap-3 rounded-full bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-xl md:bottom-6">
    <span id="catalog-toast-text"></span>
    <button type="button" id="catalog-toast-undo" hidden class="rounded-full bg-white/15 px-2.5 py-1 text-[11px] font-bold text-amber-300 hover:bg-white/25">Undo</button>
</div>

<style>
    #catalog-toast[hidden], #mobile-saved-badge[hidden], #mobile-saved-empty[hidden], #catalog-toast-undo[hidden] { display: none !important; }
    @media (max-width: 767px) {
        .mobile-bottom-sheet, .product-dialog, .equipment-dialog {
            margin: auto 0 0 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            max-height: 88vh !important;
            border-radius: 24px 24px 0 0 !important;
            animation: sheetSlideUp 240ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes sheetSlideUp {
            from { transform: translateY(32px); opacity: 0.6; }
            to { transform: translateY(0); opacity: 1; }
        }
    }
    .fav-btn[aria-pressed="true"] svg {
        fill: #dc2626;
        stroke: #dc2626;
        animation: heartPop 300ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    @keyframes heartPop {
        0% { transform: scale(1); }
        45% { transform: scale(1.35); }
        100% { transform: scale(1); }
    }
</style>

<script>
(() => {
    const STORAGE_KEY = 'sqt_catalog_favorites_v1';
    const badge = document.getElementById('mobile-saved-badge');
    const sheet = document.getElementById('mobile-saved-sheet');
    const listEl = document.getElementById('mobile-saved-list');
    const emptyEl = document.getElementById('mobile-saved-empty');
    const toast = document.getElementById('catalog-toast');
    const toastText = document.getElementById('catalog-toast-text');
    const toastUndo = document.getElementById('catalog-toast-undo');
    let toastTimer = null;
    let lastUndo = null;

    const loadFavs = () => {
        try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); }
        catch { return []; }
    };
    const saveFavs = items => localStorage.setItem(STORAGE_KEY, JSON.stringify(items));

    const showToast = (msg, undoFn = null) => {
        toastText.textContent = msg;
        lastUndo = undoFn;
        toastUndo.hidden = !undoFn;
        toast.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { toast.hidden = true; }, 3200);
    };

    toastUndo.addEventListener('click', () => {
        if (lastUndo) { lastUndo(); lastUndo = null; }
        toast.hidden = true;
    });

    const syncUI = () => {
        const favs = loadFavs();
        const ids = new Set(favs.map(f => f.id));
        document.querySelectorAll('.fav-btn').forEach(btn => {
            btn.setAttribute('aria-pressed', String(ids.has(btn.dataset.favId)));
        });
        badge.textContent = String(favs.length);
        badge.hidden = favs.length === 0;
    };

    document.addEventListener('click', e => {
        const btn = e.target.closest('.fav-btn');
        if (!btn) return;
        e.stopPropagation();
        e.preventDefault();
        const item = {
            id: btn.dataset.favId,
            title: btn.dataset.favTitle,
            subtitle: btn.dataset.favSubtitle || '',
            image: btn.dataset.favImage || '',
            url: window.location.pathname,
        };
        let favs = loadFavs();
        const exists = favs.some(f => f.id === item.id);
        if (exists) {
            favs = favs.filter(f => f.id !== item.id);
            saveFavs(favs);
            syncUI();
            showToast(`Removed ${item.title} from Saved`, () => {
                const cur = loadFavs();
                if (!cur.some(f => f.id === item.id)) cur.push(item);
                saveFavs(cur);
                syncUI();
            });
        } else {
            favs.push(item);
            saveFavs(favs);
            syncUI();
            showToast(`Saved ${item.title}`, () => {
                saveFavs(loadFavs().filter(f => f.id !== item.id));
                syncUI();
            });
        }
    });

    document.getElementById('mobile-saved-trigger')?.addEventListener('click', () => {
        const favs = loadFavs();
        listEl.innerHTML = '';
        emptyEl.hidden = favs.length > 0;
        listEl.hidden = favs.length === 0;
        favs.forEach(item => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-3';
            row.innerHTML = `
                <img src="${item.image}" alt="" class="h-14 w-14 shrink-0 rounded-xl bg-white object-contain p-1">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-slate-900"></p>
                    <p class="truncate text-xs text-slate-500"></p>
                </div>
                <button type="button" data-remove-id="${item.id}" aria-label="Remove" class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 shadow-sm">Remove</button>
            `;
            row.querySelector('p:first-child').textContent = item.title;
            row.querySelector('p:last-child').textContent = item.subtitle;
            row.querySelector('[data-remove-id]').addEventListener('click', () => {
                saveFavs(loadFavs().filter(f => f.id !== item.id));
                syncUI();
                row.remove();
                if (loadFavs().length === 0) { emptyEl.hidden = false; listEl.hidden = true; }
            });
            listEl.appendChild(row);
        });
        sheet.showModal();
    });

    document.getElementById('mobile-saved-clear')?.addEventListener('click', () => {
        saveFavs([]);
        syncUI();
        listEl.innerHTML = '';
        listEl.hidden = true;
        emptyEl.hidden = false;
    });

    syncUI();
})();
</script>
