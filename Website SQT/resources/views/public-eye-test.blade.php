<style>
    #public-eye-test{width:min(94vw,760px);max-width:760px;max-height:94vh;margin:auto;padding:0;border:0;border-radius:18px;box-shadow:0 24px 70px #0f172a50;color:#17233a}
    #public-eye-test[open]{display:flex;flex-direction:column;overflow:hidden}
    #public-eye-test::backdrop{background:#0f172a99}
    #public-eye-test [hidden]{display:none!important}
    .pet-header{flex-shrink:0;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:10px 22px;background:#edf5ff;border-bottom:1px solid #dbeafe}
    .pet-header h2{margin:2px 0 0;font-size:18px;font-weight:700;line-height:1.25}.pet-header p{margin:0;color:#0054a6;font-size:10px;letter-spacing:.1em;font-weight:700}
    .pet-close{display:flex;align-items:center;justify-content:center;border:1px solid #bfdbfe;background:#fff;border-radius:50%;width:32px;height:32px;font-size:20px;line-height:1;color:#1e40af;cursor:pointer}
    .pet-body{flex:1 1 auto;min-height:0;padding:14px 22px;overflow-y:auto}
    .pet-body h3{margin:0;font-size:15px;line-height:1.3}.pet-body p{line-height:1.45}.pet-muted{color:#52627a;font-size:13px;margin:2px 0 0}
    .pet-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:14px 0}
    .pet-card{padding:14px;border:1px solid #dbeafe;border-radius:12px;background:#f5f9ff}.pet-card h3{margin:0 0 6px;font-size:15px;font-weight:700}.pet-card p{margin:0;font-size:13px;color:#52627a}
    .pet-input{width:100%;padding:7px 10px;border:1px solid #bdcde2;border-radius:8px;background:white;color:#17233a;font-size:14px}.pet-label{display:block;font-size:13px;font-weight:600;margin:10px 0 4px}
    .pet-checkbox-label{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;margin:8px 0 0;cursor:pointer}
    .pet-button{padding:8px 16px;border:0;border-radius:7px;background:#0054a6;color:white;font-size:14px;font-weight:700;cursor:pointer;white-space:nowrap}.pet-button:disabled{opacity:.45;cursor:not-allowed}
    .pet-tabs{display:flex;gap:6px;overflow-x:auto;border-bottom:1px solid #dbeafe;margin-bottom:10px}.pet-tab{white-space:nowrap;padding:7px 10px;border:0;background:transparent;color:#52627a;font-size:14px;font-weight:600;cursor:pointer}.pet-tab[aria-selected=true]{color:#0054a6;border-bottom:3px solid #0054a6}.pet-tab.complete:after{content:' ✓';color:#16803c}
    .pet-grid{display:grid;grid-template-columns:repeat(5,1fr);width:min(100%,350px,42vh);margin:10px auto}.pet-cell{aspect-ratio:1;display:grid;place-items:center;font-weight:700;font-size:clamp(16px,min(4vw,3.2vh),26px);line-height:1}
    .pet-current{outline:3px solid #0054a6;outline-offset:-3px}.pet-form{display:flex;align-items:end;gap:10px;margin-top:8px}.pet-form label{flex:1}.pet-form .pet-label{margin:0 0 4px}
    .pet-plate{display:block;width:min(100%,260px,38vh);aspect-ratio:1;object-fit:contain;margin:10px auto}
    .pet-near-sample{max-width:520px;margin:10px auto;padding:14px 16px;border:1px solid #dbeafe;border-radius:10px;background:#fff;color:#111;line-height:1.5}
    .pet-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:12px;padding-top:10px;border-top:1px solid #e2e8f0}
    .pet-report-row{display:flex;justify-content:space-between;gap:15px;padding:11px 0;border-bottom:1px solid #e2e8f0}
    @media(max-width:600px){.pet-cards{grid-template-columns:1fr}.pet-body{padding:14px 16px}.pet-header{padding:10px 16px}.pet-form{align-items:stretch;flex-direction:column}.pet-grid{width:min(100%,320px,40vh)}}
</style>
<dialog id="public-eye-test" aria-labelledby="public-eye-title">
    <header class="pet-header"><div><p>NDT TRAINING</p><h2 id="public-eye-title">Eye Test</h2></div><form method="dialog"><button class="pet-close" aria-label="Close eye test">&times;</button></form></header>
    <div class="pet-body">
        <div id="pet-intro">
            <p class="pet-muted">Learn about the three vision tests below before you begin. Enter your name to include it in your final report.</p>
            <div class="pet-cards">
                <article class="pet-card"><h3>Shade of Grey</h3><p>Practice distinguishing numbers at different levels of grey contrast.</p></article>
                <article class="pet-card"><h3>Ishihara Color Blind</h3><p>Practice recognizing numbers in colored patterns that can help identify color vision deficiencies.</p></article>
                <article class="pet-card"><h3>Near Vision</h3><p>Practice reading small text at close range, with or without corrective lenses.</p></article>
            </div>
            <p class="pet-muted">These digital tests are for practice only, and results are not saved. They do not replace a professional vision examination or certification. Screen size, zoom, lighting, and device can affect the results.</p>
            <form id="pet-start-form"><label class="pet-label" for="pet-name">Participant name</label><input class="pet-input" id="pet-name" required maxlength="100" autocomplete="name" placeholder="Enter your full name"><button class="pet-button" style="margin-top:12px">Start Eye Test &rarr;</button></form>
        </div>
        <div id="pet-exams" hidden>
            <nav class="pet-tabs" aria-label="Eye tests"><button type="button" class="pet-tab" data-test="grey">Shade of Grey</button><button type="button" class="pet-tab" data-test="color">Ishihara Color Blind</button><button type="button" class="pet-tab" data-test="near">Near Vision</button></nav>
            <div id="pet-grey" hidden><h3><strong>Shade of Grey</strong></h3><p class="pet-muted">Enter the number in the highlighted square. Leave your answer blank if you cannot see it.</p><div id="pet-grid" class="pet-grid" aria-label="Contrast test grid"></div><form class="pet-form" id="pet-grey-form"><label><span class="pet-label">Square <span id="pet-grey-index"></span> / 25</span><input class="pet-input" id="pet-grey-answer" inputmode="numeric" autocomplete="off"></label><button class="pet-button">Next</button></form></div>
            <div id="pet-color" hidden><h3><strong>Ishihara Color Blind</strong></h3><p class="pet-muted">Enter the number you see in the image. Leave your answer blank if you cannot see it.</p><img id="pet-plate" class="pet-plate" alt="Ishihara color test plate"><p id="pet-plate-error" class="pet-muted" hidden>The image could not be loaded. Check your connection or try again.</p><form class="pet-form" id="pet-color-form"><label><span class="pet-label">Image <span id="pet-color-index"></span> / 12</span><input class="pet-input" id="pet-color-answer" inputmode="numeric" autocomplete="off"></label><button class="pet-button" id="pet-color-next">Next</button></form></div>
            <div id="pet-near" hidden><h3><strong>Near Vision</strong></h3><p class="pet-muted">Read and enter the code in the text. This exercise uses three text sizes and is not calibrated as a Jaeger chart.</p><label class="pet-checkbox-label"><input type="checkbox" id="pet-glasses"> Wearing glasses or corrective lenses</label><div class="pet-near-sample" id="pet-near-sample"></div><form class="pet-form" id="pet-near-form"><label><span class="pet-label">Code in the text <span id="pet-near-index"></span> / 3</span><input class="pet-input" id="pet-near-answer" autocomplete="off"></label><button class="pet-button">Next</button></form><p class="pet-muted" style="margin-top:6px">If you cannot read the code, leave your answer blank and continue.</p></div>
            <div id="pet-complete" hidden><p class="pet-muted" id="pet-complete-text"></p><button type="button" class="pet-button" id="pet-next-test" style="margin-top:10px">Next Test &rarr;</button></div>
            <div class="pet-footer"><button type="button" class="pet-button" id="pet-report-button" disabled>View Final Report</button><p class="pet-muted">The report will be available after all three tests are complete.</p></div>
        </div>
        <div id="pet-report" hidden><h3 style="font-size:18px;font-weight:700">Final Report</h3><p class="pet-muted">Practice results for <strong id="pet-report-name"></strong></p><div id="pet-report-results"></div><p class="pet-muted" style="margin-top:14px">These results are for practice only, are not saved, and are not a diagnosis or proof of qualification. An official examination requires suitable equipment and conditions, and evaluation by a qualified professional.</p><button type="button" class="pet-button" id="pet-restart" style="margin-top:12px">Start Again</button></div>
    </div>
</dialog>
<script>
(() => {
    const $ = id => document.getElementById(id);
    const dialog = $('public-eye-test'), order = ['grey','color','near'];
    const numbers = [['2','7','8','2','1'],['23','6','4','32','5'],['5','4','65','65','46'],['1','64','32','542','64'],['46','6','35','46','63']];
    const backgrounds = ['#e5e5e5','#cccccc','#8c8c8c','#595959','#333333'];
    const colors = [['#999','#a3a3a3','#b3b3b3','#d9d9d9','#fff'],['#8c8c8c','#a6a6a6','#c0c0c0','#e6e6e6','#fff'],['#333','#808080','#999','#d9d9d9','#fff'],['#1a1a1a','#4d4d4d','#808080','#a6a6a6','#ccc'],['#000','#262626','#737373','#999','#ccc']];
    const plates = ['12','8','6','29','57','5','3','15','74','2','6','97'];
    const nearTexts = [
        ['She saw me and thought I made a most awkward appearance. Then I turned and went down Chestnut Street and a part of Walnut Street, eating my roll all ', ' the way, and found myself again at Market Street wharf near the boat I came in. Being filled with of my rolls, I gave the other two to a woman and her children.'],
        ['Not knowing the different of money and the greater cheapness, I bade him give me three penny worth of any sort. He gave me three puffy rolls. I was surprised at the quantity but ', " took it, and having no room in my pockets, I walked off with a roll under each arm. Thus I went up Market Street as far as Fourth Street, passing by the house of Mr. Reed, my future wife's father."],
        ['I was dirty from my journey, and I know no soul nor where to look for lodging. I was very hungry, and my whole stock of cash consisted of a Dutch dollar, and about a shilling. ', " market house I met a boy with bread. I had made many a meal on bread, and asked him where he got it. I then went to the baker's and asked for biscuit such we have in Boston."]
    ];
    const plateBase = @json(asset('images/ishihara'));
    let state, active, name;
    function reset(){state={grey:{index:0,score:0},color:{index:0,score:0},near:{index:0,score:0,code:'',glasses:false}};active='grey';$('pet-name').value='';$('pet-intro').hidden=false;$('pet-exams').hidden=true;$('pet-report').hidden=true}
    function updateTabs(){document.querySelectorAll('#public-eye-test .pet-tab').forEach(tab=>{tab.setAttribute('aria-selected',String(tab.dataset.test===active));tab.classList.toggle('complete',state[tab.dataset.test].done===true)});$('pet-report-button').disabled=!order.every(key=>state[key].done)}
    function show(test){active=test;updateTabs();order.forEach(key=>$('pet-'+key).hidden=true);const completed=state[test].done;$('pet-complete').hidden=!completed;if(completed){$('pet-complete-text').textContent='This test is complete.';const next=order.find(key=>!state[key].done);$('pet-next-test').hidden=!next;return} $('pet-'+test).hidden=false;if(test==='grey')renderGrey();if(test==='color')renderColor();if(test==='near')renderNear()}
    function renderGrey(){const grid=$('pet-grid');grid.replaceChildren();numbers.forEach((row,r)=>row.forEach((num,c)=>{const cell=document.createElement('div');cell.className='pet-cell'+(r*5+c===state.grey.index?' pet-current':'');cell.style.backgroundColor=backgrounds[r];cell.style.color=colors[r][c];cell.textContent=num;grid.appendChild(cell)}));$('pet-grey-index').textContent=state.grey.index+1;$('pet-grey-answer').value=''}
    function renderColor(){const index=state.color.index,img=$('pet-plate');$('pet-color-index').textContent=index+1;$('pet-color-answer').value='';$('pet-plate-error').hidden=true;$('pet-color-next').disabled=true;img.hidden=false;img.onload=()=>{$('pet-color-next').disabled=false};img.onerror=()=>{img.hidden=true;$('pet-plate-error').hidden=false;$('pet-color-next').disabled=true};img.src=plateBase+'/'+(index+1)+'.jpg'}
    function renderNear(){const s=state.near;if(!s.code){const chars='ABCDEFGHJKLMNPQRSTUVWXYZ23456789';s.code=Array.from({length:4},()=>chars[Math.floor(Math.random()*chars.length)]).join('')}const sample=$('pet-near-sample');sample.style.fontSize=['12px','10px','8.5px'][s.index];const code=document.createElement('strong');code.style.color='#0054a6';code.style.backgroundColor='#e4efff';code.textContent='['+s.code+']';sample.replaceChildren(document.createTextNode(nearTexts[s.index][0]),code,document.createTextNode(nearTexts[s.index][1]));$('pet-near-index').textContent=s.index+1;$('pet-near-answer').value='';$('pet-glasses').checked=s.glasses}
    $('pet-start-form').addEventListener('submit',e=>{e.preventDefault();name=$('pet-name').value.trim();if(!name)return;$('pet-intro').hidden=true;$('pet-exams').hidden=false;show('grey')});
    document.querySelectorAll('#public-eye-test .pet-tab').forEach(tab=>tab.addEventListener('click',()=>show(tab.dataset.test)));
    $('pet-grey-form').addEventListener('submit',e=>{e.preventDefault();const s=state.grey;if($('pet-grey-answer').value.trim()===numbers[Math.floor(s.index/5)][s.index%5])s.score++;if(++s.index===25)s.done=true;show('grey')});
    $('pet-color-form').addEventListener('submit',e=>{e.preventDefault();const s=state.color;if($('pet-color-answer').value.trim()===plates[s.index])s.score++;if(++s.index===plates.length)s.done=true;show('color')});
    $('pet-glasses').addEventListener('change',e=>state.near.glasses=e.target.checked);
    $('pet-near-form').addEventListener('submit',e=>{e.preventDefault();const s=state.near;if($('pet-near-answer').value.trim().toUpperCase()===s.code)s.score++;s.code='';if(++s.index===3)s.done=true;show('near')});
    $('pet-next-test').addEventListener('click',()=>{const next=order.find(key=>!state[key].done);if(next)show(next)});
    $('pet-report-button').addEventListener('click',()=>{if(!order.every(key=>state[key].done))return;$('pet-exams').hidden=true;$('pet-report').hidden=false;$('pet-report-name').textContent=name;const rows=[['Shade of Grey',state.grey.score+' / 25'],['Ishihara Color Blind',state.color.score+' / 12'],['Near Vision',state.near.score+' / 3 codes read'+(state.near.glasses?' · with corrective lenses':' · without corrective lenses')]];const container=$('pet-report-results');container.replaceChildren();rows.forEach(([label,value])=>{const row=document.createElement('div');row.className='pet-report-row';const title=document.createElement('strong'),result=document.createElement('span');title.textContent=label;result.textContent=value;row.append(title,result);container.appendChild(row)})});
    $('pet-restart').addEventListener('click',reset);dialog.addEventListener('close',reset);reset();
})();
</script>
