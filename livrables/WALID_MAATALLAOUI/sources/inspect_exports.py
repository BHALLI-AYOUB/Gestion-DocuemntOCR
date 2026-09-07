from pathlib import Path
import pymupdf as fitz
from PIL import Image,ImageDraw,ImageFont
import json,zipfile,re
ROOT=Path(__file__).resolve().parents[1];OUT=ROOT/'controle';findings={}
font=ImageFont.truetype('C:/Windows/Fonts/arialbd.ttf',20)
for file in ROOT.glob('*.pdf'):
    doc=fitz.open(file);name=file.stem;items=[];texts=[];pages=[]
    for i,p in enumerate(doc):
        pix=p.get_pixmap(matrix=fitz.Matrix(1.3,1.3),alpha=False)
        im=Image.frombytes('RGB',[pix.width,pix.height],pix.samples)
        im.thumbnail((900,1080));canvas=Image.new('RGB',(920,1120) if p.rect.height>p.rect.width else (920,565),'#e1e7e6')
        canvas.paste(im,((canvas.width-im.width)//2,32));ImageDraw.Draw(canvas).text((12,6),f'{name} • {i+1}',font=font,fill='#19343e')
        items.append(canvas);text=p.get_text();texts.append(text)
        pages.append({'page':i+1,'words':len(text.split()),'start':' | '.join(text.splitlines()[1:3]),'images':len(p.get_images()),'bottom':max((b[3] for b in p.get_text('blocks')),default=0)})
    for start in range(0,len(items),4):
        ims=items[start:start+4];w=ims[0].width;h=ims[0].height;sheet=Image.new('RGB',(w*2,h*2),'#d7dfdd')
        for j,im in enumerate(ims):sheet.paste(im,((j%2)*w,(j//2)*h))
        sheet.save(OUT/f'{name}_{start+1:02}-{min(start+4,len(items)):02}.jpg',quality=90)
    (OUT/(name+'.txt')).write_text('\n\n'.join(texts),encoding='utf-8')
    findings[name]={'pages':len(doc),'details':pages,'pdf_metadata':doc.metadata}
with zipfile.ZipFile(ROOT/'Presentation_WALID_MAATALLAOUI.pptx') as z:
    allxml='\n'.join(z.read(n).decode('utf-8') for n in z.namelist() if n.endswith('.xml'))
    findings['pptx']={'slides':len([n for n in z.namelist() if re.fullmatch(r'ppt/slides/slide\d+.xml',n)]),'notes':len([n for n in z.namelist() if re.fullmatch(r'ppt/notesSlides/notesSlide\d+.xml',n)]),'forbidden_found':[s for s in ['intégration fiscale','intégration fiscal','société mère','95 %','Tabbakh','Maghraoui','cinquième année','5ème année'] if s.lower() in allxml.lower()]}
(OUT/'inspection.json').write_text(json.dumps(findings,ensure_ascii=False,indent=2),encoding='utf-8')
print(json.dumps({k:({a:b for a,b in v.items() if a!='details' and a!='pdf_metadata'}) for k,v in findings.items()},ensure_ascii=False,indent=2))
