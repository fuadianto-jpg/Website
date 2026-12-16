from PIL import Image, ImageDraw, ImageFont
from pathlib import Path
import math, struct, subprocess, wave
import numpy as np

P=Path(__file__).resolve().parent
ROOT=P.parent
FF=P/'vendor/imageio_ffmpeg/binaries/ffmpeg-win-x86_64-v9.0.2.exe'
W,H,FPS=1280,720,24
images={}
for name,file in [('refael','ics-home-refael-inspection-v6.png'),('edy','ics-home-edy-landscape-v3.png'),('abdi','ics-inspection-abdi-latest.png'),('logo','logo-ics.png')]:
    im=Image.open(ROOT/'public/images'/file).convert('RGBA'); im.thumbnail((590,470) if name!='logo' else (130,70),Image.Resampling.LANCZOS);images[name]=im
def font(n,bold=False): return ImageFont.truetype('C:/Windows/Fonts/'+('arialbd.ttf' if bold else 'arial.ttf'),n)
F={n:font(n,n in [14,16,23,42,55,58]) for n in [14,16,18,20,23,24,42,55,58]}
lines=[(-20,18,152,96),(15,-20,67,142),(99,-10,195,174),(188,-20,112,153),(260,-10,319,132),(335,17,167,89),(-20,98,132,45),(10,180,172,118),(48,270,87,88),(-10,233,163,251),(126,270,219,74),(203,270,244,111),(328,210,182,153),(334,250,237,32),(-12,130,99,210),(65,30,242,15),(151,39,311,96),(119,192,308,238),(22,251,228,179),(224,-12,308,186),(-9,64,76,3),(178,135,322,53),(45,115,201,221),(161,-10,17,173),(275,266,315,114)]
bg=Image.new('RGB',(W+260,H+220),'white'); d=ImageDraw.Draw(bg)
for y in range(-110,H+220,106):
 for x in range(-130,W+260,130):
  for a,b,c,e in lines: d.line((x+a*130/320,y+b*106/260,x+c*130/320,y+e*106/260),fill=(232,239,246),width=1)
scenes=[(0,4,None,'INDEPENDENT INSPECTION AND CERTIFICATION SERVICES',['Independent expertise.','Reliable results.'],'Di setiap pekerjaan, keselamatan dimulai dari kepercayaan.'),
 (4,10,'refael','INSPECTION',['See more.','Understand better.'],'Kami membantu memahami kondisi peralatan melalui inspeksi yang teliti.'),
 (10,16,'edy','CERTIFICATION',['Confidence in','every decision.'],'Mendukung kebutuhan sertifikasi sesuai persyaratan yang berlaku.'),
 (16,22,'abdi','TESTING',['Precision reveals','what matters.'],'Pengujian membantu pengambilan keputusan yang lebih yakin.'),
 (22,26,None,'OUR SERVICES',['Inspection.','Certification. Testing.'],'Inspection. Certification. Testing.'),
 (26,30,None,'PT INDOTECH CITRA SINERGI',['Independent expertise.','Reliable results.'],'Kepercayaan di setiap detail.')]
def frame(t):
 offset=int(t*5)%130; im=bg.crop((offset,offset//2,offset+W,offset//2+H)).convert('RGBA');d=ImageDraw.Draw(im)
 d.rectangle((0,0,W,75),fill=(255,255,255,245));d.line((0,74,W,74),fill='#e5edf5',width=1);im.alpha_composite(images['logo'],(65,9));d.text((210,20),'PT Indotech Citra Sinergi',font=F[16],fill='#172033');d.text((210,43),'Independent Inspection and Certification Services',font=F[14],fill='#718096')
 scene=next(s for s in scenes if s[0]<=t<s[1]);start,end,person,eyebrow,title,caption=scene; p=t-start; fade=min(1,p/.65,(end-t)/.5);fade=max(0,min(1,fade));ease=1-(1-min(1,p/.9))**3
 layer=Image.new('RGBA',(W,H));q=ImageDraw.Draw(layer);shift=round(30*(1-ease));
 if person:
  art=images[person];layer.alpha_composite(art,(660+shift,116+(470-art.height)//2));
  names={'refael':('Refael','Operational Manager'),'edy':('Edy','Senior Inspector'),'abdi':('Abdi','NDT Inspector')};n,role=names[person]
  q.text((720,600),n+'  —  '+role,font=F[16],fill='#43566f')
 q.text((78,155+shift),eyebrow,font=F[16],fill='#24599f')
 y=220+shift
 for i,line in enumerate(title):
  size=55 if len(line)<23 else 42
  if i==1 and scene[0] in (0,26):
   box=q.textbbox((78,y),line,font=F[size]);q.rectangle((78,y+size-7,min(box[2],600),y+size+2),fill='#d6e7ff')
  q.text((78,y),line,font=F[size],fill='#172033');y+=67 if size==55 else 58
 if scene[0]==22:
  q.text((80,420),'Tiga layanan. Satu komitmen.',font=F[24],fill='#617085')
 elif scene[0]==26:
  q.rounded_rectangle((78,405,310,459),radius=6,fill='#24599f');q.text((98,421),'icsinergi.web.id',font=F[20],fill='white')
 elif not person:
  q.text((80,410),'Inspection  •  Certification  •  Testing',font=F[20],fill='#617085')
 if person:
  sub={'refael':['Memahami kondisi peralatan','dengan lebih baik.'],'edy':['Mendukung kebutuhan keselamatan','dan kesesuaian.'],'abdi':['Melihat lebih dalam,','memahami lebih baik.']}[person]
  q.text((80,405),sub[0],font=F[23],fill='#52667f');q.text((80,440),sub[1],font=F[23],fill='#52667f')
 layer.putalpha(layer.getchannel('A').point(lambda v:round(v*fade)));im=Image.alpha_composite(im,layer)
 d=ImageDraw.Draw(im);d.rounded_rectangle((170,656,1110,697),radius=8,fill=(18,35,56,220));bbox=d.textbbox((0,0),caption,font=F[18]);d.text(((W-(bbox[2]-bbox[0]))/2,665),caption,font=F[18],fill='white')
 return im.convert('RGB')

def music():
 sr=22050; sec=30; t=np.arange(sr*sec)/sr; out=np.zeros_like(t)
 chords=[(130.81,164.81,196.00),(110,138.59,164.81),(146.83,185,220),(130.81,164.81,196)]
 for k,ch in enumerate(chords):
  start=k*7.5; env=np.clip((t-start)/1.5,0,1)*np.clip((start+9-t)/2,0,1)
  for hz in ch:out+=np.sin(2*np.pi*hz*t)*env*.018
 out*=np.minimum(1,t/1.5)*np.minimum(1,(30-t)/2)
 with wave.open(str(P/'ambient.wav'),'wb') as w:w.setnchannels(1);w.setsampwidth(2);w.setframerate(sr);w.writeframes((np.clip(out,-1,1)*32767).astype('<i2').tobytes())

def main():
 music(); cmd=[str(FF),'-y','-loglevel','error','-f','rawvideo','-pix_fmt','rgb24','-s','1280x720','-r',str(FPS),'-i','-','-c:v','libx264','-preset','veryfast','-crf','20','-pix_fmt','yuv420p',str(P/'visual-tanpa-audio.mp4')]
 proc=subprocess.Popen(cmd,stdin=subprocess.PIPE)
 for i in range(30*FPS):
  proc.stdin.write(frame(i/FPS).tobytes())
 proc.stdin.close()
 if proc.wait()!=0:raise RuntimeError('Video render failed')
 ins=[str(FF),'-y','-loglevel','error','-i',str(P/'visual-tanpa-audio.mp4'),'-i',str(P/'ambient.wav')]
 for i in range(6):ins+=['-i',str(P/f'narasi-{i}.mp3')]
 delays=[0,4000,10000,16000,22000,26000];filters=['[1:a]volume=0.35[m]']
 for i,delay in enumerate(delays):filters.append(f'[{i+2}:a]atempo=1.25,volume=1.0,adelay={delay}|{delay}[v{i}]')
 filters.append('[m]'+''.join(f'[v{i}]' for i in range(6))+'amix=inputs=7:duration=longest:normalize=0[a]')
 ins+=['-filter_complex',';'.join(filters),'-map','0:v','-map','[a]','-c:v','copy','-c:a','aac','-b:a','160k','-t','30','-movflags','+faststart',str(P/'ICS-Kepercayaan-di-Setiap-Detail.mp4')]
 subprocess.run(ins,check=True);print(P/'ICS-Kepercayaan-di-Setiap-Detail.mp4')
if __name__=='__main__':main()
