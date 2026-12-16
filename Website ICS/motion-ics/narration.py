import asyncio, sys
from pathlib import Path
sys.path.insert(0,str(Path(__file__).parent/'vendor'))
import edge_tts

lines=[
 'Di setiap pekerjaan, keselamatan dimulai dari kepercayaan.',
 'Kami membantu memahami kondisi peralatan melalui inspeksi yang teliti.',
 'Mendukung kebutuhan sertifikasi sesuai persyaratan yang berlaku.',
 'Dan melakukan pengujian untuk membantu pengambilan keputusan yang lebih yakin.',
 'Inspeksi. Sertifikasi. Pengujian.',
 'PT Indotech Citra Sinergi. Kepercayaan di setiap detail.'
]
async def main():
    for index,line in enumerate(lines):
        await edge_tts.Communicate(line,'id-ID-ArdiNeural',rate='+10%').save(str(Path(__file__).parent/f'narasi-{index}.mp3'))
asyncio.run(main())
