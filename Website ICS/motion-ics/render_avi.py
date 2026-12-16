from PIL import Image, ImageDraw, ImageFont
from pathlib import Path
import io, math, struct

ROOT = Path(__file__).resolve().parent.parent
OUT = Path(__file__).with_name('ICS-motion-graphic.avi')
W,H,FPS,SECONDS=960,540,12,25
imgs=[Image.open(ROOT/'public/images'/n).convert('RGBA') for n in ['logo-ics.png','ics-inspection-loga-safety.png','ics-certification-munir-logo-v4.png','inspection-ut-thickness-38dl.png']]
font=lambda size,bold=False: ImageFont.truetype('C:/Windows/Fonts/'+('arialbd.ttf' if bold else 'arial.ttf'),size)
fonts={n:font(n,n in (13,15,39,44)) for n in [13,15,17,19,20,39,44]}
def chunk(tag,data): return tag+struct.pack('<I',len(data))+data+(b'\0' if len(data)%2 else b'')
def frame(t):
    scene=min(4,int(t//5)); p=t-scene*5
    a=min(1,max(0,p/.6),max(0,(5-p)/.45)); a=1-(1-a)**3
    im=Image.new('RGB',(W,H),(9,28,49));d=ImageDraw.Draw(im)
    for i in range(11): d.line((600+i*68,0,375+i*68,H),fill=(25,51,72),width=1)
    layer=Image.new('RGBA',(W,H)); q=ImageDraw.Draw(layer)
    def txt(pos,s,size,col='white',bold=False): q.text(pos,s,font=fonts[size],fill=col,stroke_width=0)
    if scene==0:
        source=imgs[1]; w=520; h=round(w*source.height/source.width); layer.alpha_composite(source.resize((w,h),Image.Resampling.LANCZOS),(480,H-h))
        q.rectangle((70,90,117,94),fill='#e83c4e');txt((70,112),'PT INDOTECH CITRA SINERGI',13,'#a6c9e9',True)
        txt((70,181),'Safety starts',44,bold=True);txt((70,237),'with clarity.',44,bold=True)
        txt((73,302),'Independent expertise.',20,'#d4e4f2');txt((73,332),'Reliable results.',20,'#d4e4f2')
    elif scene<4:
        source=imgs[[0,1,2,3][scene]]; pw,ph=470,540; scale=max(pw/source.width,ph/source.height)*(1.03+p*.008); rw,rh=int(source.width*scale),int(source.height*scale)
        pic=source.resize((rw,rh),Image.Resampling.LANCZOS); crop=pic.crop(((rw-pw)//2,(rh-ph)//2,(rw-pw)//2+pw,(rh-ph)//2+ph));layer.alpha_composite(crop,(490,0))
        q.rectangle((0,0,480,H),fill=(10,31,54,255));q.rectangle((70,105,118,109),fill=['','#25a96d','#e0434a','#e8b545'][scene])
        data=[None,('01 / INSPECTION','See more.','Understand better.','Inspeksi untuk mendukung','operasi yang aman.'),('02 / CERTIFICATION','Confidence','in every decision.','Mendukung kebutuhan','sertifikasi peralatan industri.'),('03 / TESTING','Precision','beneath the surface.','Pengujian untuk memahami','kondisi peralatan.')][scene]
        txt((70,130),data[0],15,'#a6c9e9',True);txt((70,204),data[1],39,bold=True);txt((70,251),data[2],39,bold=True);txt((72,326),data[3],17,'#d4e4f2');txt((72,352),data[4],17,'#d4e4f2')
    else:
        q.rounded_rectangle((70,65,183,124),8,fill='white'); logo=imgs[0].copy();logo.thumbnail((90,44),Image.Resampling.LANCZOS);layer.alpha_composite(logo,(81+(90-logo.width)//2,72+(44-logo.height)//2))
        txt((70,190),'Independent expertise.',44,bold=True);txt((70,247),'Reliable results.',44,bold=True);txt((72,318),'Inspection  •  Certification  •  Testing',19,'#bed7ea')
        q.rectangle((72,367,117,370),fill='#e53b47');txt((72,393),'icsinergi.web.id',20,bold=True);txt((72,434),'PT INDOTECH CITRA SINERGI',13,'#a6c9e9',True)
    layer.putalpha(layer.getchannel('A').point(lambda n:int(n*a)));im=Image.alpha_composite(im.convert('RGBA'),layer).convert('RGB');d=ImageDraw.Draw(im);d.rectangle((70,500,891,501),fill=(76,101,121));d.rectangle((70,500,70+int(821*t/25),501),fill=(84,199,160))
    b=io.BytesIO();im.save(b,'JPEG',quality=82,subsampling=0);return b.getvalue()

def listchunk(kind,data): return chunk(b'LIST',kind+data)
def render():
    n=FPS*SECONDS; frames=[frame(i/FPS) for i in range(n)]; maxsize=max(map(len,frames)); rate=FPS
    avih=struct.pack('<14I',int(1000000/FPS),maxsize*FPS,0,0x10,n,0,1,maxsize,W,H,0,0,0,0)
    strh=struct.pack('<4s4sIHHIIIIIIIIhhhh',b'vids',b'MJPG',0,0,0,0,1,rate,0,n,maxsize,0xffffffff,0,0,0,W,H)
    strf=struct.pack('<IiiHH4sIiiII',40,W,H,1,24,b'MJPG',W*H*3,0,0,0,0)
    hdrl=listchunk(b'hdrl',chunk(b'avih',avih)+listchunk(b'strl',chunk(b'strh',strh)+chunk(b'strf',strf)))
    movi=b'';entries=[];offset=4
    for f in frames:
        data=chunk(b'00dc',f);entries.append(struct.pack('<4sIII',b'00dc',0x10,offset,len(f)));movi+=data;offset+=len(data)
    body=b'AVI '+hdrl+listchunk(b'movi',movi)+chunk(b'idx1',b''.join(entries));OUT.write_bytes(b'RIFF'+struct.pack('<I',len(body))+body);print(OUT,OUT.stat().st_size)
if __name__=='__main__': render()
