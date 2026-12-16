@php($alumniEntries = \App\Http\Controllers\Admin\AlumniGalleryController::entries())
<section id="alumni-gallery" class="training-section rounded-2xl border border-blue-100 bg-white p-6 sm:p-10">
    <div class="alumni-heading"><div><p class="text-xs font-bold uppercase tracking-widest text-brand-700">Our alumni</p>
    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Alumni Gallery</h2>
    <p class="mt-3 max-w-3xl leading-relaxed text-slate-600">A look at the people and training batches who have learned with PT Sarana Quality Teknik.</p></div>
    @if(count($alumniEntries))
        <div class="alumni-filters">
            <label for="alumni-filter-year">Year <select id="alumni-filter-year"><option value="">All years</option>@foreach(collect($alumniEntries)->pluck('year')->unique()->sortDesc() as $year)<option value="{{ $year }}">{{ $year }}</option>@endforeach</select></label>
        </div>
    @endif
    </div>
    @if(count($alumniEntries))
        <p id="alumni-no-results" class="mt-4 text-sm text-slate-500" hidden>No alumni photos match the selected filters.</p>
        <div class="alumni-grid mt-6">
            @foreach($alumniEntries as $entry)
                @php($period = !empty($entry['period_start']) && !empty($entry['period_end']) ? \Carbon\Carbon::parse($entry['period_start'])->format('d M Y').' – '.\Carbon\Carbon::parse($entry['period_end'])->format('d M Y') : '')
                <article class="alumni-card" data-alumni-card data-method="{{ $entry['method'] }}" data-batch="{{ $entry['batch'] }}" data-year="{{ $entry['year'] }}" data-period="{{ $period }}">
                    <button type="button" data-alumni-open class="alumni-open" aria-label="View photo: {{ $entry['method'] }}, batch {{ $entry['batch'] }}">
                    <div class="alumni-poster"><div class="alumni-photo-frame"><img class="alumni-photo" src="{{ route('alumni-photo', $entry['id']) }}" alt="Alumni {{ $entry['method'] }}, batch {{ $entry['batch'] }}, {{ $entry['year'] }}" loading="lazy"></div>
                    <div class="alumni-brand-top"><img src="{{ asset('images/logo-sqt.png') }}" alt="" class="alumni-logo"><div><strong>PT Sarana Quality Teknik</strong><span>NDT Precision You Can Trust</span></div></div>
                    <div class="alumni-caption"><div class="alumni-caption-info"><p class="alumni-caption-label">NDT TRAINING</p><h3>{{ $entry['method'] }}</h3><p>Batch {{ $entry['batch'] }} · {{ $entry['year'] }}</p>@if($period)<p>{{ $period }}</p>@endif</div></div></div></button>
                </article>
            @endforeach
        </div>
    @else
        <p class="mt-6 text-sm text-slate-500">Alumni photos will be available here soon.</p>
    @endif
</section>
<dialog id="alumni-detail" aria-labelledby="alumni-detail-title">
    <div class="alumni-dialog-header"><h2 id="alumni-detail-title">Alumni photo</h2><form method="dialog"><button aria-label="Close photo details" class="alumni-dialog-close">&times;</button></form></div>
    <div class="alumni-dialog-body"><div id="alumni-detail-poster"></div><div class="alumni-dialog-actions"><button type="button" id="alumni-detail-download">Download image &darr;</button><span id="alumni-detail-message" role="status"></span></div></div>
</dialog>
<style>
    .alumni-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,320px),1fr));gap:20px}.alumni-card{overflow:hidden;border:1px solid #dbeafe;border-radius:12px;background:#fff;max-width:500px}.alumni-card[hidden]{display:none}.alumni-filters{display:flex;gap:16px;flex-wrap:wrap}.alumni-filters label{font-size:14px;font-weight:600;color:#34465e}.alumni-filters select{display:block;min-width:160px;margin-top:6px;padding:9px 30px 9px 10px;border:1px solid #bfdbfe;border-radius:8px;background:#fff}.alumni-poster{position:relative;container-type:inline-size}.alumni-photo{display:block;width:100%;height:auto}.alumni-caption{position:absolute;bottom:0;left:0;right:0;height:21%;display:flex;align-items:center;gap:2.5%;padding:1.5% 4%;background:linear-gradient(transparent,rgba(4,20,42,.78));color:white;text-shadow:0 1px 4px rgba(0,0,0,.8)}.alumni-logo{width:9%;max-height:80%;object-fit:contain;flex:none}.alumni-caption-info{min-width:0}.alumni-caption-label{font-size:1.7cqw;line-height:1.1;font-weight:700;letter-spacing:.05em;color:white}.alumni-caption h3{font-size:3cqw;line-height:1.15;font-weight:800;margin:.7% 0}.alumni-caption-info p:not(.alumni-caption-label){font-size:2.1cqw;line-height:1.25;color:white}.alumni-actions{padding:12px 16px;text-align:left;border-top:1px solid #e5efff}.alumni-message{display:block;font-size:12px;color:#b91c1c;margin-top:6px}
</style>
<style>
    .alumni-open{display:block;width:100%;padding:0;border:0;text-align:left;cursor:pointer;background:none}.alumni-open:focus-visible{outline:3px solid #0054a6;outline-offset:-3px}.alumni-poster{aspect-ratio:4/3;display:flex;flex-direction:column;background:#fff}.alumni-photo-frame{height:74%;min-height:0;padding:1.2% 1.2% 0;background:#fff radial-gradient(#93b4dc 1px,transparent 1px) 0 0/16px 16px}.alumni-photo{display:block;width:100%;height:100%;min-height:0;object-fit:contain;object-position:center;background:transparent;border-radius:4px 4px 0 0}.alumni-brand-top{position:absolute;top:3%;left:4%;display:flex;align-items:center;gap:6px;color:#fff;text-shadow:0 1px 4px #000,0 0 8px #0008}.alumni-brand-top .alumni-logo{width:6cqw;height:6cqw;object-fit:contain}.alumni-brand-top strong,.alumni-brand-top span{display:block;line-height:1.15}.alumni-brand-top strong{font-size:2.1cqw}.alumni-brand-top span{font-size:1.45cqw}.alumni-caption{position:static;height:26%;flex:none;background:#fff radial-gradient(#93b4dc 1px,transparent 1px) 0 0/16px 16px;color:#102b54;text-shadow:none}.alumni-caption-label{color:#0054a6}.alumni-caption h3{display:inline;background:linear-gradient(transparent 55%,#bfdbfe 55%);box-decoration-break:clone;-webkit-box-decoration-break:clone;color:#102b54}.alumni-caption-info p:not(.alumni-caption-label){color:#34465e}.alumni-caption-info .alumni-motto{font-style:italic;font-size:1.8cqw;color:#34465e}
    .alumni-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;flex-wrap:wrap}.alumni-filters{justify-content:flex-end}.alumni-filters label{display:flex;align-items:center;gap:8px}.alumni-filters select{margin-top:0;min-width:120px}
    .alumni-poster::after{content:"";position:absolute;inset:0;border:clamp(3px,.7cqw,6px) solid #fff;box-shadow:inset 0 0 0 2px #93b4dc;pointer-events:none}.alumni-photo-frame{padding:2.4% 2.4% 0}.alumni-caption{padding-left:5%;padding-right:5%}
    #alumni-detail{width:min(92vw,900px);max-width:900px;max-height:92vh;margin:auto;padding:0;border:0;border-radius:16px;box-shadow:0 24px 70px #0f172a55}#alumni-detail::backdrop{background:#0f172a99}.alumni-dialog-header{display:flex;justify-content:space-between;align-items:center;padding:16px 22px;background:#edf5ff;border-bottom:1px solid #dbeafe;color:#102b54}.alumni-dialog-header h2{font-size:20px;font-weight:700}.alumni-dialog-close{width:36px;height:36px;border-radius:50%;border:1px solid #bfdbfe;background:white;font-size:24px;line-height:1;color:#1e40af}.alumni-dialog-body{max-height:calc(92vh - 70px);overflow:auto;padding:20px}.alumni-dialog-body .alumni-poster{overflow:hidden;border-radius:10px}.alumni-dialog-actions{display:flex;align-items:center;gap:15px;margin-top:16px}.alumni-dialog-actions button{border:0;border-radius:7px;background:#0054a6;padding:10px 18px;color:white;font-weight:700}.alumni-dialog-actions button:disabled{opacity:.5}#alumni-detail-message{font-size:13px;color:#b91c1c}
</style>
<script>
(() => { const year=document.getElementById('alumni-filter-year');if(!year)return;const filter=()=>{let visible=0;document.querySelectorAll('[data-alumni-card]').forEach(card=>{card.hidden=!!(year.value&&card.dataset.year!==year.value);if(!card.hidden)visible++});document.getElementById('alumni-no-results').hidden=visible>0};year.addEventListener('change',filter)})();
const alumniDialog=document.getElementById('alumni-detail');let activeAlumniCard=null;
document.querySelectorAll('[data-alumni-card]').forEach(card=>card.querySelector('[data-alumni-open]').addEventListener('click',()=>{activeAlumniCard=card;document.getElementById('alumni-detail-poster').replaceChildren(card.querySelector('.alumni-poster').cloneNode(true));document.getElementById('alumni-detail-message').textContent='';alumniDialog.showModal()}));
document.getElementById('alumni-detail-download').addEventListener('click',async event=>{
    const card=activeAlumniCard;if(!card)return;const button=event.currentTarget,message=document.getElementById('alumni-detail-message');button.disabled=true;message.textContent='';
    try {
        const load=src=>new Promise((resolve,reject)=>{const img=new Image();img.onload=()=>resolve(img);img.onerror=reject;img.src=src});
        const [photo,logo]=await Promise.all([load(card.querySelector('.alumni-photo').src),load(card.querySelector('.alumni-logo').src)]);
        const canvas=document.createElement('canvas');canvas.width=1600;canvas.height=1200;const ctx=canvas.getContext('2d');
        const w=canvas.width,h=canvas.height,band=h*.26,top=h-band,unit=Math.min(w/1400,band/220),logoSize=Math.min(w*.09,band*.75),x=w*.155;
        const inset=w*.024,frameWidth=w-2*inset,frameHeight=top-inset;ctx.fillStyle='#fff';ctx.fillRect(0,0,w,h);ctx.fillStyle='#93b4dc';for(let dy=12*unit;dy<h;dy+=30*unit){for(let dx=12*unit;dx<w;dx+=30*unit){ctx.beginPath();ctx.arc(dx,dy,1.4*unit,0,Math.PI*2);ctx.fill()}}const scale=Math.min(frameWidth/photo.naturalWidth,frameHeight/photo.naturalHeight),photoW=photo.naturalWidth*scale,photoH=photo.naturalHeight*scale;ctx.drawImage(photo,inset+(frameWidth-photoW)/2,inset+(frameHeight-photoH)/2,photoW,photoH);
        ctx.drawImage(logo,w*.04,h*.03,w*.06,w*.06);ctx.fillStyle='#fff';ctx.shadowColor='rgba(0,0,0,.8)';ctx.shadowBlur=8*unit;ctx.shadowOffsetY=2*unit;ctx.font='bold '+(28*unit)+'px sans-serif';ctx.fillText('PT Sarana Quality Teknik',w*.115,h*.065,w*.7);ctx.font=(20*unit)+'px sans-serif';ctx.fillText('NDT Precision You Can Trust',w*.115,h*.09,w*.7);
        ctx.shadowBlur=0;ctx.shadowOffsetY=0;ctx.fillStyle='#0054a6';ctx.font='bold '+(20*unit)+'px sans-serif';ctx.fillText('NDT TRAINING',w*.04,top+band*.20,w*.9);
        ctx.font='bold '+(38*unit)+'px sans-serif';const titleWidth=Math.min(ctx.measureText(card.dataset.method).width,w*.9);ctx.fillStyle='#bfdbfe';ctx.fillRect(w*.04,top+band*.36,titleWidth,band*.075);ctx.fillStyle='#102b54';ctx.fillText(card.dataset.method,w*.04,top+band*.42,w*.9);
        ctx.fillStyle='#34465e';ctx.font=(26*unit)+'px sans-serif';ctx.fillText('Batch '+card.dataset.batch+' · '+card.dataset.year,w*.04,top+band*.59,w*.9);
        if(card.dataset.period){ctx.font=(24*unit)+'px sans-serif';ctx.fillText(card.dataset.period,w*.04,top+band*.75,w*.9)}
        ctx.strokeStyle='#fff';ctx.lineWidth=w*.014;ctx.strokeRect(0,0,w,h);ctx.strokeStyle='#93b4dc';ctx.lineWidth=Math.max(2,w*.002);const border=w*.008;ctx.strokeRect(border,border,w-2*border,h-2*border);
        const blob=await new Promise(resolve=>canvas.toBlob(resolve,'image/png'));if(!blob)throw new Error('Export failed');
        const link=document.createElement('a'),url=URL.createObjectURL(blob);link.href=url;link.download='sqt-alumni-'+card.dataset.year+'-'+card.dataset.batch.replace(/[^a-z0-9-]+/gi,'-')+'.png';link.click();setTimeout(()=>URL.revokeObjectURL(url),1000);
    } catch(error){message.textContent='Unable to download the image. Please try again.'} finally{button.disabled=false}
});
</script>
