const fs = require('fs');
const path = require('path');
const { chromium } = require('C:/Program Files/WindowsApps/OpenAI.CodexPrimaryRuntime.v26-1123-915-0_26.1123.915.0_x64__3k8sg7r9htsxt/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '..');
const files = ['logo-ics.png','ics-inspection-loga-safety.png','ics-certification-munir-logo-v4.png','inspection-ut-thickness-38dl.png'];
const images = files.map(f => 'data:image/png;base64,' + fs.readFileSync(path.join(root,'public/images',f)).toString('base64'));
(async () => {
 const browser = await chromium.launch({headless:true,executablePath:'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',args:['--allow-file-access-from-files','--autoplay-policy=no-user-gesture']});
 const page = await browser.newPage({viewport:{width:1280,height:720},deviceScaleFactor:1});
 await page.setContent('<body style="margin:0;background:#07172b"><canvas id="c" width="1280" height="720"></canvas></body>');
 const result = await page.evaluate(async (urls) => {
  const imgs = await Promise.all(urls.map(src => new Promise((resolve,reject)=>{const i=new Image();i.onload=()=>resolve(i);i.onerror=reject;i.src=src})));
  const c=document.querySelector('canvas'),x=c.getContext('2d');
  const ease=v=>1-Math.pow(1-Math.min(1,Math.max(0,v)),3);
  function cover(im,px,py,w,h,zoom=1){const s=Math.max(w/im.width,h/im.height)*zoom;const iw=im.width*s,ih=im.height*s;x.drawImage(im,px+(w-iw)/2,py+(h-ih)/2,iw,ih)}
  function text(t,px,py,size,weight='700',color='#fff'){x.fillStyle=color;x.font=`${weight} ${size}px Arial`;x.fillText(t,px,py)}
  function draw(t){
   const scene=Math.min(4,Math.floor(t/5)), p=t-scene*5, a=ease(p/.7), out=Math.min(1,(5-p)/.45), alpha=Math.max(0,Math.min(a,out));
   x.clearRect(0,0,1280,720);x.fillStyle='#091a30';x.fillRect(0,0,1280,720);
   const g=x.createLinearGradient(0,0,1280,720);g.addColorStop(0,'#0a203b');g.addColorStop(1,'#123a59');x.fillStyle=g;x.fillRect(0,0,1280,720);
   x.globalAlpha=.14;for(let j=0;j<11;j++){x.strokeStyle='#9ab8d3';x.lineWidth=1;x.beginPath();x.moveTo(800+j*90,0);x.lineTo(500+j*90,720);x.stroke()}x.globalAlpha=1;
   x.globalAlpha=alpha;
   if(scene===0){
    x.save();x.globalAlpha=alpha*.92;let im=imgs[1],w=690,h=w*im.height/im.width;x.drawImage(im,650+(1-a)*90,720-h,w,h);x.restore();
    x.fillStyle='#e83c4e';x.fillRect(92,119,62*a,5);text('PT INDOTECH CITRA SINERGI',92,161,18,'700','#9bc4e7');
    text('Safety starts',92,270,66);text('with clarity.',92,345,66);text('Independent expertise.',96,404,26,'400','#d4e4f2');text('Reliable results.',96,442,26,'400','#d4e4f2');
   } else if(scene<4){
    x.save();x.beginPath();x.rect(645,0,635,720);x.clip();cover(imgs[scene===1?1:scene===2?2:3],645,0,635,720,1.03+p*.008);x.restore();
    const shade=x.createLinearGradient(550,0,840,0);shade.addColorStop(0,'#0a213b');shade.addColorStop(1,'rgba(10,33,59,0)');x.fillStyle=shade;x.fillRect(550,0,290,720);
    const data=[null,['01  /  INSPECTION','See more.','Understand better.','Inspeksi untuk mendukung','operasi yang aman.'],['02  /  CERTIFICATION','Confidence','in every decision.','Mendukung kebutuhan','sertifikasi peralatan industri.'],['03  /  TESTING','Precision','beneath the surface.','Pengujian untuk memahami','kondisi peralatan.']][scene];
    x.fillStyle=['','#25a96d','#e0434a','#e8b545'][scene];x.fillRect(92,140,64*a,5);text(data[0],92,185,18,'700','#9bc4e7');text(data[1],92,293,52);text(data[2],92,354,52);text(data[3],94,425,22,'400','#d4e4f2');text(data[4],94,458,22,'400','#d4e4f2');
   } else {
    x.fillStyle='#fff';x.beginPath();x.roundRect(90,90,150,78,12);x.fill();let im=imgs[0];let scale=Math.min(120/im.width,58/im.height);x.drawImage(im,105+(120-im.width*scale)/2,100+(58-im.height*scale)/2,im.width*scale,im.height*scale);
    text('Independent expertise.',92,282,59);text('Reliable results.',92,350,59);text('Inspection  •  Certification  •  Testing',96,425,23,'400','#bed7ea');
    x.fillStyle='#e53b47';x.fillRect(96,489,60,5);text('icsinergi.web.id',96,546,27,'700','#fff');text('PT INDOTECH CITRA SINERGI',96,594,16,'700','#9bc4e7');
   }
   x.globalAlpha=1;x.fillStyle='#ffffff33';x.fillRect(92,667,1096,2);x.fillStyle='#54c7a0';x.fillRect(92,667,1096*Math.min(t/25,1),2);
  }
  const stream=c.captureStream(24);const mime=MediaRecorder.isTypeSupported('video/mp4;codecs=avc1')?'video/mp4;codecs=avc1':'video/webm;codecs=vp9';
  const recorder=new MediaRecorder(stream,{mimeType:mime,videoBitsPerSecond:5000000});const chunks=[];recorder.ondataavailable=e=>{if(e.data.size)chunks.push(e.data)};
  const done=new Promise(resolve=>recorder.onstop=resolve);recorder.start();let start=performance.now();
  await new Promise(resolve=>{function frame(now){const t=(now-start)/1000;draw(Math.min(t,24.99));if(t<25)requestAnimationFrame(frame);else resolve()}requestAnimationFrame(frame)});recorder.stop();await done;
  const blob=new Blob(chunks,{type:mime});const data=await new Promise(resolve=>{const r=new FileReader();r.onload=()=>resolve(r.result);r.readAsDataURL(blob)});return {mime,data};
 },images);
 const ext=result.mime.startsWith('video/mp4')?'mp4':'webm';const output=path.join(__dirname,`ICS-motion-graphic.${ext}`);fs.writeFileSync(output,Buffer.from(result.data.split(',')[1],'base64'));console.log(output, fs.statSync(output).size, result.mime);await browser.close();
})().catch(e=>{console.error(e);process.exit(1)});
