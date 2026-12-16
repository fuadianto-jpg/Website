{{-- Prototype: only description text is translated; headings and controls remain English. --}}
<style>
.language-switch{display:flex;gap:2px;padding:3px;border:1px solid #d7dee8;border-radius:7px;background:#f5f7fa;flex:none}
.language-switch button{border:0;border-radius:4px;padding:8px 10px;background:transparent;color:#475569;font-weight:700;cursor:pointer}
.language-switch button[aria-pressed="true"]{background:#24599f;color:#fff}
@media(max-width:800px){.language-switch{margin-left:auto}.header-inner{gap:8px}}
</style>
<script>
(function(){
 const translations=@json(require resource_path('views/ics-translation-draft.php'));
 const header=document.querySelector('.header-inner'), old=header&&header.querySelector('.contact-btn');
 if(!header||!old)return;
 const group=document.createElement('div');group.className='language-switch';group.setAttribute('role','group');group.setAttribute('aria-label','Description language');
 group.innerHTML='<button type="button" data-language="en">EN</button><button type="button" data-language="id">IN</button>';
 old.replaceWith(group);
 const entries=[];
 document.querySelectorAll('main p, main .lead, main .section-head p, main span, main li').forEach(el=>{
  if(el.children.length||el.hasAttribute('data-scheme-en'))return;
  const original=el.textContent.trim();if(translations[original])entries.push({el,original});
 });
 function setLanguage(lang){
  document.querySelectorAll('[data-scheme-en]').forEach(el=>{el.textContent=lang==='id'?el.dataset.schemeId:el.dataset.schemeEn;el.lang=lang});
  entries.forEach(({el,original})=>{el.textContent=lang==='id'?translations[original]:original;el.lang=lang});
  group.querySelectorAll('button').forEach(btn=>btn.setAttribute('aria-pressed',String(btn.dataset.language===lang)));
  try{localStorage.setItem('ics-description-language',lang)}catch(e){}
 }
 group.addEventListener('click',e=>{const btn=e.target.closest('button[data-language]');if(btn)setLanguage(btn.dataset.language)});
 let lang='en';try{lang=localStorage.getItem('ics-description-language')||'en'}catch(e){}setLanguage(lang==='id'?'id':'en');
})();
</script>
