<style>
.header .nav a,.header .nav a:hover,.header .nav a:focus-visible{color:#334155!important}.home-section-tabs,.service-section-tabs,.accreditation-tabs{background:#fff!important;border-bottom-color:#d9dee5!important}.home-section-tabs a,.service-section-tabs a,.accreditation-tabs a{text-transform:none!important;letter-spacing:normal!important;color:#4b5563!important}.home-section-tabs a:hover,.home-section-tabs a:focus-visible,.service-section-tabs a:hover,.service-section-tabs a:focus-visible,.accreditation-tabs a:hover,.accreditation-tabs a:focus-visible{background:#f3f4f6!important;color:#1f2937!important;border-bottom-color:#6b7280!important}

.mobile-menu-toggle{display:none}
@media(max-width:800px){
 .header-inner{min-height:68px;gap:10px;padding-top:8px;padding-bottom:8px}
 .brand{min-width:0;gap:8px;flex:1}.brand img{width:54px;height:40px;flex:none}.brand strong{font-size:13px;line-height:1.25}.brand small{font-size:9px;line-height:1.3;margin-top:2px}
 .mobile-menu-toggle{display:flex;align-items:center;justify-content:center;gap:7px;min-height:44px;padding:9px 12px;border:1px solid #d3dfed;border-radius:7px;background:#fff;color:#172f53;font:700 13px Inter,Arial,sans-serif;cursor:pointer}
 .mobile-menu-toggle .menu-icon{font-size:20px;line-height:1}
 .nav{display:none;order:3;width:100%;padding:4px 0 8px;gap:0;white-space:normal;overflow:visible;flex-direction:column;align-items:stretch}
 .nav.is-open{display:flex}.nav a{padding:12px 10px;border-top:1px solid #edf1f6;line-height:1.3}
 .home-tabs-inner,.service-tabs-inner,.accreditation-tabs{scrollbar-width:thin;scrollbar-color:#9badc2 transparent;overscroll-behavior-x:contain;-webkit-overflow-scrolling:touch}
 .home-tabs-inner a,.service-tabs-inner a,.accreditation-tabs a{min-height:44px;display:flex;align-items:center;padding:11px 14px;font-size:11px}
 .accreditation-tabs{top:var(--service-header-height,68px)}.service-section-tabs.accreditation-tabs{display:none}
 .hero-inner{padding-top:38px;padding-bottom:38px}.hero h1{font-size:clamp(34px,9vw,44px);line-height:1.12}.lead{font-size:16px;line-height:1.65}
 .wrap{padding-left:18px;padding-right:18px}img,video{max-width:100%}.section{padding-top:55px;padding-bottom:55px}
}
@media(max-width:360px){.brand small{display:none}.brand strong{font-size:12px}.brand img{width:46px}.mobile-menu-toggle{padding:8px}}
@media(min-width:801px){
 .hero > .wrap{min-height:700px;display:flex;align-items:center;padding-top:45px!important;padding-bottom:45px!important}
 .hero > .hero-inner{display:grid}
 .hero .inspection-hero-layout{width:100%}
}
@media(max-width:800px){
 .accreditation-hero-figure img,.certification-carousel img{height:clamp(220px,70vw,340px);object-position:center bottom}
 .accreditation-hero-figure figcaption,.certification-carousel figcaption{margin-top:10px}
}
@media (min-width:801px) and (max-width:1350px){
 .header-inner{min-height:76px;gap:14px;flex-wrap:wrap;padding-top:8px;padding-bottom:8px}
 .header .brand{flex:1;min-width:0;gap:10px}
 .header .brand img{width:65px;height:42px;flex:none}
 .header .brand strong{font-size:15px;line-height:1.2}
 .header .brand small{font-size:11px;line-height:1.3;margin-top:3px}
 .header .mobile-menu-toggle{display:flex;align-items:center;justify-content:center;gap:7px;min-height:44px;padding:9px 12px;border:1px solid #d3dfed;border-radius:7px;background:#fff;color:#172f53;font:700 13px Inter,Arial,sans-serif;cursor:pointer}
 .header .mobile-menu-toggle .menu-icon{font-size:20px;line-height:1}
 .header .nav{display:none;order:3;width:100%;padding:4px 0 8px;gap:0;white-space:normal;overflow:visible;flex-direction:column;align-items:stretch}
 .header .nav.is-open{display:flex}.header .nav a{padding:12px 10px;border-top:1px solid #edf1f6;line-height:1.3}
}
/* Keep the full portrait within its own box and anchor it above the caption. */
.accreditation-hero-figure img,.certification-carousel img{object-position:center bottom}
.accreditation-hero-figure img[alt="Bagus Setya Budi coordinating workplace safety"]{transform:none}
.accreditation-hero-figure figcaption,.certification-carousel figcaption{position:relative;margin-top:10px}
@media(max-width:600px){
 .header .header-inner{display:flex;flex-wrap:wrap;justify-content:flex-start;column-gap:10px;row-gap:6px}
 .header .brand{flex:0 0 100%;min-width:0;order:0}
 .header .brand strong,.header .brand small{white-space:nowrap}
 .header .brand small{display:block;font-size:9px}
 .header .mobile-menu-toggle{order:1}
 .header .language-switch{order:2;margin-left:auto}
 .header .nav{order:3}
}
.home-tabs-inner,.service-tabs-inner,.accreditation-tabs{scrollbar-width:none!important;-ms-overflow-style:none}
.home-tabs-inner::-webkit-scrollbar,.service-tabs-inner::-webkit-scrollbar,.accreditation-tabs::-webkit-scrollbar{display:none;width:0;height:0}
@media(max-width:800px){
 .home-services-compact .scheme-tabs button{display:flex;flex-direction:column;justify-content:flex-start;align-items:flex-start}
 .home-services-compact .scheme-tabs button span{margin-top:7px}
}
</style>
<script>
(function(){
 const button=document.querySelector('.mobile-menu-toggle'),nav=document.querySelector('.header .nav'),header=document.querySelector('.header');
 if(!button||!nav||!header)return;
 const sync=()=>{const height=header.getBoundingClientRect().height+'px';document.documentElement.style.setProperty('--home-header-height',height);document.documentElement.style.setProperty('--service-header-height',height)};
 const close=()=>{nav.classList.remove('is-open');button.setAttribute('aria-expanded','false');sync()};
 button.addEventListener('click',()=>{const open=nav.classList.toggle('is-open');button.setAttribute('aria-expanded',String(open));sync()});
 nav.addEventListener('click',e=>{if(e.target.closest('a'))close()});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&button.getAttribute('aria-expanded')==='true'){close();button.focus()}});
 window.addEventListener('resize',()=>{if(window.innerWidth>1350)close();else sync()});
 if(window.ResizeObserver)new ResizeObserver(sync).observe(header);sync();
})();
</script>
