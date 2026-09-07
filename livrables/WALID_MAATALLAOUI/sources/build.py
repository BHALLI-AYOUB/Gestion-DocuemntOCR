from pathlib import Path
import json, math, textwrap, hashlib
from PIL import Image, ImageDraw, ImageFont
from docx import Document
from docx.shared import Cm, Pt, RGBColor
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.enum.text import WD_ALIGN_PARAGRAPH
from pptx import Presentation
from pptx.util import Inches, Pt as PPt
from pptx.dml.color import RGBColor as PColor
from pptx.enum.shapes import MSO_SHAPE, MSO_CONNECTOR
from pptx.enum.text import MSO_ANCHOR
from content import *

ROOT=Path(__file__).resolve().parents[1]; ASSETS=ROOT/'assets'; CONTROL=ROOT/'controle'
NAVY='19343E'; TEAL='167B70'; SAND='EEDBB3'; LIGHT='F2F6F5'; GRAY='53656B'; WHITE='FFFFFF'
FONT='Aptos'; FONTFILE='C:/Windows/Fonts/arial.ttf'; BOLDFILE='C:/Windows/Fonts/arialbd.ttf'

def box(x,y,w,h,title,body='',color=TEAL): return dict(x=x,y=y,w=w,h=h,title=title,body=body,color=color)
def edge(x1,y1,x2,y2,label=''): return (x1,y1,x2,y2,label)
DIAGRAMS={
 'architecture': dict(boxes=[box(.02,.32,.19,.27,'NAVIGATEUR','Blade · Bootstrap\nJavaScript'),box(.29,.08,.38,.19,'ROUTES + SESSION','Authentification et autorisation'),box(.29,.37,.38,.19,'CONTRÔLEURS','Opérations documentaires et RH'),box(.29,.68,.38,.19,'MODÈLES ELOQUENT','Relations et requêtes'),box(.76,.05,.22,.20,'EXTRACTION','PDFParser / Tesseract'),box(.76,.37,.22,.20,'FICHIERS','Stockage sur disque'),box(.76,.69,.22,.20,'SQLITE','Base locale')],edges=[edge(.21,.40,.29,.18,'requête'),edge(.48,.27,.48,.37),edge(.48,.56,.48,.68),edge(.67,.78,.76,.78),edge(.67,.44,.76,.47),edge(.67,.40,.76,.18)]),
 'usecases':dict(boxes=[box(.02,.10,.22,.20,'SALARIÉ','Session et périmètre'),box(.02,.61,.22,.22,'APPROBATEURS / RH','Selon la demande'),box(.35,.04,.29,.21,'DOCUMENTS','Classer · consulter\nExtraire · rechercher'),box(.35,.36,.29,.21,'DEMANDES','Créer · suivre\nCongé / absence'),box(.35,.68,.29,.21,'ADMINISTRATION','Frais · annuaire\nPrésences'),box(.75,.36,.23,.26,'DÉCISIONS','Responsable → direction\n→ RH pour les congés')],edges=[edge(.24,.18,.35,.14),edge(.24,.22,.35,.46),edge(.24,.24,.35,.78),edge(.24,.72,.75,.60,'droits spécifiques'),edge(.64,.47,.75,.47)]),
 'data_docs':dict(boxes=[box(.02,.08,.29,.35,'User','id · matricule\ntype · service\nsolde_conge'),box(.61,.04,.36,.43,'UploadedFile','id · user_id\ndepartment · type\noriginal_name · path\nocr_text · deleted_at'),box(.02,.64,.29,.25,'Service','id · nomService'),box(.61,.63,.36,.29,'DepartmentAssignment','user_id · department_name\nassigned_by · assigned_at')],edges=[edge(.31,.22,.61,.22,'1 → 0..* propriétaire'),edge(.31,.40,.61,.69,'1 → 0..* affectations'),edge(.31,.79,.61,.79,'correspondance de libellé')]),
 'data_rh':dict(boxes=[box(.02,.32,.20,.30,'User','id · matricule\nsolde_conge'),box(.34,.04,.25,.21,'Demande','user_id · type · status'),box(.72,.03,.26,.22,'Demandes_conge','demande_id · période\napprobateurs / décisions'),box(.72,.32,.26,.20,'Absence','demande_id · date · motif'),box(.34,.36,.25,.21,'Frais','user_id · dépenses\njustificatif · status'),box(.34,.71,.25,.21,'Attendance','user_id · shift_id\ndate · status'),box(.72,.71,.26,.21,'Shift','id · name\nstart_time · end_time')],edges=[edge(.22,.37,.34,.15,'1 → *'),edge(.22,.47,.34,.47,'1 → *'),edge(.22,.59,.34,.82,'1 → *'),edge(.59,.11,.72,.11,'détails'),edge(.59,.20,.72,.40,'détails'),edge(.72,.82,.59,.82,'1 → *')]),
 'data_overview':dict(boxes=[box(.37,.34,.26,.28,'USER','Profil · service · matricule'),box(.02,.02,.28,.24,'DOCUMENTS','UploadedFile\nTexte et métadonnées'),box(.70,.02,.28,.24,'AFFECTATIONS','DepartmentAssignment\nDépartement par libellé'),box(.02,.70,.28,.25,'DEMANDES','Demande\nCongé / absence'),box(.38,.73,.25,.22,'FRAIS','Dépenses et justificatif'),box(.70,.70,.28,.25,'PRÉSENCES','Attendance → Shift\nDate et créneau')],edges=[edge(.37,.36,.30,.20,'1 → *'),edge(.63,.36,.70,.20,'1 → *'),edge(.39,.62,.28,.74,'1 → *'),edge(.50,.62,.50,.73,'1 → *'),edge(.61,.62,.72,.74,'1 → *')]),
 'sequence_ocr':dict(lanes=['Utilisateur','Laravel / fichiers','Extraction','SQLite'],messages=[(0,1,'1. Importer et classer'),(1,3,'2. Enregistrer les métadonnées'),(0,1,'3. Demander le traitement'),(1,2,'4. PDF textuel : PDFParser'),(1,2,'   Image : Tesseract ; scan PDF : conversion + OCR'),(2,1,'5. Retourner le texte ou une erreur'),(1,3,'6. Conserver texte et date'),(1,0,'7. Afficher ; permettre la recherche')]),
 'sequence_leave':dict(lanes=['Salarié','Responsable','Direction','RH / application'],messages=[(0,3,'1. Créer la demande'),(3,1,'2. Soumettre au responsable désigné'),(1,3,'3. Première décision'),(3,2,'4. Soumettre au directeur désigné'),(2,3,'5. Deuxième décision'),(3,3,'6. RH : finaliser et débiter une fois'),(3,0,'7. État final et PDF'),(3,3,'8. Nouvelle décision : conflit 409')])
}

def wrapped(draw,text,font,width):
    lines=[]
    for line in text.split('\n'):
        cur=''
        for word in line.split():
            probe=(cur+' '+word).strip()
            if draw.textlength(probe,font=font)>width and cur: lines.append(cur);cur=word
            else:cur=probe
        lines.append(cur)
    return lines

def raster_diagram(name,spec):
    W,H=1800,1000; im=Image.new('RGB',(W,H),'#'+WHITE); dr=ImageDraw.Draw(im)
    ft=ImageFont.truetype(BOLDFILE,31); fb=ImageFont.truetype(FONTFILE,27); fl=ImageFont.truetype(FONTFILE,24)
    def arrow(a,b,color=GRAY):
        dr.line([a,b],fill='#'+color,width=3); ang=math.atan2(b[1]-a[1],b[0]-a[0]);s=12
        dr.polygon([b,(b[0]-s*math.cos(ang-.5),b[1]-s*math.sin(ang-.5)),(b[0]-s*math.cos(ang+.5),b[1]-s*math.sin(ang+.5))],fill='#'+color)
    if 'lanes' in spec:
        xs=[int((.12+i*.253)*W) for i in range(4)]
        for x,label in zip(xs,spec['lanes']):
            dr.rounded_rectangle((x-190,15,x+190,108),radius=14,fill='#'+NAVY)
            dr.text((x,60),label,font=ft,fill='white',anchor='mm')
            dr.line((x,110,x,H-35),fill='#CAD6D3',width=3)
        for i,(a,b,label) in enumerate(spec['messages']):
            y=185+i*100
            if a==b:
                # Note placée dans la moitié droite pour garder un diagramme compact.
                dr.rounded_rectangle((xs[a]-590,y-44,xs[a]+185,y+18),radius=8,fill='#'+SAND)
                dr.text((xs[a]-570,y-30),label,font=fl,fill='#'+NAVY)
            else:
                arrow((xs[a],y),(xs[b],y)); tx=min(xs[a],xs[b])+14
                dr.rectangle((tx,y-38,tx+dr.textlength(label,font=fl)+10,y-3),fill='white')
                dr.text((tx,y-35),label,font=fl,fill='#'+NAVY)
    else:
        for x1,y1,x2,y2,label in spec['edges']:
            arrow((x1*W,y1*H),(x2*W,y2*H))
            if label:
                x=(x1+x2)/2*W;y=(y1+y2)/2*H-24;tw=dr.textlength(label,font=fl)
                dr.rectangle((x-tw/2-6,y-3,x+tw/2+6,y+28),fill='white');dr.text((x,y),label,font=fl,fill='#'+GRAY,anchor='mt')
        for b in spec['boxes']:
            x,y,w,h=b['x']*W,b['y']*H,b['w']*W,b['h']*H
            dr.rounded_rectangle((x,y,x+w,y+h),radius=18,fill='#'+LIGHT,outline='#C6D6D2',width=2)
            dr.rounded_rectangle((x,y,x+w,y+65),radius=15,fill='#'+b['color'])
            dr.rectangle((x,y+40,x+w,y+65),fill='#'+b['color'])
            titlefont=ft if dr.textlength(b['title'],font=ft)<w-20 else ImageFont.truetype(BOLDFILE,25)
            dr.text((x+w/2,y+32),b['title'],font=titlefont,fill='white',anchor='mm')
            lines=wrapped(dr,b['body'],fb,w-30); start=y+84
            for j,line in enumerate(lines):dr.text((x+w/2,start+j*36),line,font=fb,fill='#'+NAVY,anchor='mt')
    im.save(ASSETS/(name+'.png'))

def field(p,code):
    r=OxmlElement('w:r');f=OxmlElement('w:fldChar');f.set(qn('w:fldCharType'),'begin');r.append(f);p._p.append(r)
    r=OxmlElement('w:r');t=OxmlElement('w:instrText');t.set(qn('xml:space'),'preserve');t.text=' '+code+' ';r.append(t);p._p.append(r)
    r=OxmlElement('w:r');f=OxmlElement('w:fldChar');f.set(qn('w:fldCharType'),'end');r.append(f);p._p.append(r)

def setup_doc():
    d=Document();s=d.sections[0];s.page_width=Cm(21);s.page_height=Cm(29.7)
    s.top_margin=Cm(2.0);s.bottom_margin=Cm(1.8);s.left_margin=Cm(2.1);s.right_margin=Cm(2.1)
    s.header_distance=Cm(.85);s.footer_distance=Cm(.8);s.different_first_page_header_footer=True
    normal=d.styles['Normal'];normal.font.name=FONT;normal.font.size=Pt(11)
    normal.font.color.rgb=RGBColor.from_string(NAVY);normal.paragraph_format.line_spacing=1.17;normal.paragraph_format.space_after=Pt(9)
    for name,size,col in [('Title',34,NAVY),('Heading 1',23,NAVY),('Heading 2',20,TEAL),('Heading 3',13,TEAL)]:
        st=d.styles[name];st.font.name=FONT;st.font.size=Pt(size);st.font.bold=True;st.font.color.rgb=RGBColor.from_string(col)
        st.paragraph_format.space_before=Pt(0);st.paragraph_format.space_after=Pt(16)
    cap=d.styles['Caption'];cap.font.name=FONT;cap.font.size=Pt(9);cap.font.color.rgb=RGBColor.from_string(GRAY);cap.paragraph_format.space_after=Pt(8)
    for nm in ['TOC 1','TOC 2','Table of Figures']:
        if nm not in d.styles:d.styles.add_style(nm,1)
        d.styles[nm].font.name=FONT;d.styles[nm].font.size=Pt(10)
        d.styles[nm].paragraph_format.space_after=Pt(8)
    p=s.header.paragraphs[0];p.text=TITLE+'   /   WALID MAATALLAOUI';p.runs[0].font.size=Pt(8);p.runs[0].font.color.rgb=RGBColor.from_string(GRAY)
    p=s.footer.paragraphs[0];p.alignment=WD_ALIGN_PARAGRAPH.RIGHT
    r=p.add_run('PFA • EMSI • 2025–2026     |     ');r.font.size=Pt(8);field(p,'PAGE')
    d.core_properties.author=AUTHOR;d.core_properties.last_modified_by=AUTHOR;d.core_properties.title=TITLE+' — '+SUBTITLE
    d.core_properties.subject='Projet de Fin d’Année — 4ème année IIR — EMSI — 2025–2026';d.core_properties.keywords='PFA, ALF SAHEL MANAGEMENT, OCR, Laravel, SQLite';d.core_properties.comments=''
    lang=OxmlElement('w:lang');lang.set(qn('w:val'),'fr-FR');normal.element.get_or_add_rPr().append(lang)
    return d

def cover(d,guide=False):
    p=d.add_paragraph();p.paragraph_format.space_after=Pt(35);r=p.add_run('EMSI');r.bold=True;r.font.size=Pt(26);r.font.color.rgb=RGBColor.from_string(TEAL)
    d.add_paragraph('ÉCOLE MAROCAINE DES SCIENCES DE L’INGÉNIEUR')
    p=d.add_paragraph('PROJET DE FIN D’ANNÉE' if not guide else 'GUIDE D’ORAL ET DE DÉMONSTRATION');p.paragraph_format.space_before=Pt(35);p.runs[0].bold=True;p.runs[0].font.color.rgb=RGBColor.from_string(TEAL)
    d.add_paragraph('4ème année • Ingénierie Informatique et Réseaux')
    p=d.add_paragraph('ALF SAHEL\nMANAGEMENT',style='Title');p.paragraph_format.space_before=Pt(28)
    p=d.add_paragraph(SUBTITLE);p.runs[0].font.size=Pt(18);p.paragraph_format.space_after=Pt(44)
    p=d.add_paragraph('Présenté par');p.paragraph_format.space_after=Pt(5)
    p=d.add_paragraph(AUTHOR);p.runs[0].bold=True;p.runs[0].font.size=Pt(19)
    d.add_paragraph('Année universitaire 2025–2026')
    p=d.add_paragraph('DOCUMENTS  /  OCR  /  ADMINISTRATION');p.paragraph_format.space_before=Pt(45);p.runs[0].font.size=Pt(10);p.runs[0].font.color.rgb=RGBColor.from_string(TEAL)

def caption(d,kind,text):
    p=d.add_paragraph(style='Caption');p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p.add_run(kind+' ');field(p,'SEQ '+kind+' \\* ARABIC');p.add_run(' — '+text)

def table(d,title,headers,rows):
    caption(d,'Tableau',title)
    t=d.add_table(rows=1,cols=len(headers));t.autofit=False
    for i,h in enumerate(headers):t.rows[0].cells[i].text=h
    for ri,row in enumerate(rows):
        cells=t.add_row().cells
        for i,v in enumerate(row):cells[i].text=str(v)
    for ri,row in enumerate(t.rows):
        trPr=row._tr.get_or_add_trPr();cant=OxmlElement('w:cantSplit');trPr.append(cant)
        if ri==0:rep=OxmlElement('w:tblHeader');trPr.append(rep)
        for c in row.cells:
            tcPr=c._tc.get_or_add_tcPr();sh=OxmlElement('w:shd');sh.set(qn('w:fill'),TEAL if ri==0 else (LIGHT if ri%2 else WHITE));tcPr.append(sh)
            mar=OxmlElement('w:tcMar')
            for side in ['top','bottom','left','right']:
                e=OxmlElement('w:'+side);e.set(qn('w:w'),'85');e.set(qn('w:type'),'dxa');mar.append(e)
            tcPr.append(mar)
            for p in c.paragraphs:
                p.paragraph_format.space_after=Pt(2);p.paragraph_format.line_spacing=1.05
                for r in p.runs:r.font.size=Pt(9);r.font.bold=ri==0;r.font.color.rgb=RGBColor.from_string(WHITE if ri==0 else NAVY)
    d.add_paragraph().paragraph_format.space_after=Pt(0)

def build_report():
    d=setup_doc();cover(d)
    for i,pg in enumerate(PAGES):
        if i==5:
            for title,code in [('Sommaire','TOC \\o "1-1" \\h \\z'),('Liste des figures','TOC \\h \\z \\c "Figure"'),('Liste des tableaux','TOC \\h \\z \\c "Tableau"')]:
                d.add_page_break();d.add_paragraph(title,style='Title');field(d.add_paragraph(),code)
        d.add_page_break();d.add_paragraph(pg['title'],style='Heading 1' if pg['chapter'] else 'Heading 2')
        for text in pg['paras']:
            p=d.add_paragraph(text);p.alignment=WD_ALIGN_PARAGRAPH.JUSTIFY
        if pg['image']:
            file=ASSETS/pg['image'];im=Image.open(file);w,h=im.size
            maxw=16.8;maxh=10.0 if w>h else 11.5;width=min(maxw,maxh*w/h)
            p=d.add_paragraph();p.alignment=WD_ALIGN_PARAGRAPH.CENTER;p.paragraph_format.space_after=Pt(4);p.add_run().add_picture(str(file),width=Cm(width))
            caption(d,'Figure',pg['caption'])
        if pg['table']:table(d,*pg['table'])
        for b in pg['bullets']:d.add_paragraph(b,style='List Bullet')
    d.save(ROOT/'Rapport_WALID_MAATALLAOUI.docx')

def rect(sl,x,y,w,h,fill=LIGHT,line=None,radius=False):
    sh=sl.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE if radius else MSO_SHAPE.RECTANGLE,Inches(x),Inches(y),Inches(w),Inches(h))
    sh.fill.solid();sh.fill.fore_color.rgb=PColor.from_string(fill)
    if line:sh.line.color.rgb=PColor.from_string(line)
    else:sh.line.fill.background()
    if radius:
        try:sh.adjustments[0]=.12
        except Exception:pass
    from lxml import etree
    etree.SubElement(sh._element.spPr,qn_a('effectLst'))
    return sh
def tx(sl,x,y,w,h,text,size=20,color=NAVY,bold=False):
    sh=sl.shapes.add_textbox(Inches(x),Inches(y),Inches(w),Inches(h));tf=sh.text_frame;tf.clear();tf.word_wrap=True
    tf.margin_left=0;tf.margin_right=0;tf.margin_top=0;tf.margin_bottom=0
    for i,line in enumerate(text.split('\n')):
        p=tf.paragraphs[0] if i==0 else tf.add_paragraph();p.text=line;p.font.name=FONT;p.font.size=PPt(size);p.font.bold=bold;p.font.color.rgb=PColor.from_string(color);p.space_after=PPt(0)
    return sh
def arrow(sl,x1,y1,x2,y2):
    sh=sl.shapes.add_connector(MSO_CONNECTOR.STRAIGHT,Inches(x1),Inches(y1),Inches(x2),Inches(y2));sh.line.color.rgb=PColor.from_string(GRAY);sh.line.width=PPt(1.4)
    ln=sh._element.spPr.find(qn_a('ln'))
    from lxml import etree
    end=etree.SubElement(ln,qn_a('tailEnd'));end.set('type','triangle');end.set('w','sm');end.set('len','sm')
    return sh
def qn_a(s):return '{http://schemas.openxmlformats.org/drawingml/2006/main}'+s

def native_diagram(sl,name,x=.60,y=1.65,w=12.1,h=4.85):
    spec=DIAGRAMS[name]
    if 'lanes' in spec:
        xs=[x+w*(.12+i*.253) for i in range(4)]
        for xx,label in zip(xs,spec['lanes']):
            rect(sl,xx-1.23,y,2.46,.47,NAVY,radius=True);tx(sl,xx-1.16,y+.08,2.32,.35,label,16,WHITE,True)
            sh=sl.shapes.add_connector(MSO_CONNECTOR.STRAIGHT,Inches(xx),Inches(y+.5),Inches(xx),Inches(y+h));sh.line.color.rgb=PColor.from_string('CFDBD8');sh.line.width=PPt(1)
        for i,(a,b,label) in enumerate(spec['messages']):
            yy=y+.95+i*.50
            if a==b:
                rect(sl,xs[a]-3.8,yy-.23,4.98,.42,SAND,radius=True);tx(sl,xs[a]-3.7,yy-.18,4.76,.34,label,14)
            else:
                arrow(sl,xs[a],yy,xs[b],yy);start=min(xs[a],xs[b])+.08
                tw=min(len(label)*.105+.3,w-(start-x));rect(sl,start,yy-.28,tw,.27,WHITE);labelshape=tx(sl,start,yy-.29,tw,.32,label,13)
                labelshape.text_frame.word_wrap=False
    else:
        for a,b,c,e,label in spec['edges']:
            arrow(sl,x+a*w,y+b*h,x+c*w,y+e*h)
            if label:
                xx=x+(a+c)/2*w;yy=y+(b+e)/2*h-.16
                rect(sl,xx-1.02,yy,2.04,.34,WHITE);tx(sl,xx-1.0,yy,2,.35,label,11.5,GRAY)
        for b in spec['boxes']:
            xx,yy,ww,hh=x+b['x']*w,y+b['y']*h,b['w']*w,b['h']*h
            rect(sl,xx,yy,ww,hh,LIGHT,'C6D6D2',True);rect(sl,xx,yy,ww,.42,b['color'])
            sz=16 if len(b['title'])<23 else 12
            tx(sl,xx+.09,yy+.07,ww-.16,.34,b['title'],sz,WHITE,True)
            tx(sl,xx+.12,yy+.49,ww-.24,hh-.49,b['body'],14,NAVY)

def image_fit(sl,file,x,y,w,h):
    iw,ih=Image.open(file).size;ratio=min(w/iw,h/ih);nw,nh=iw*ratio,ih*ratio
    sl.shapes.add_picture(str(file),Inches(x+(w-nw)/2),Inches(y+(h-nh)/2),width=Inches(nw),height=Inches(nh))

def build_slides():
    prs=Presentation();prs.slide_width=Inches(13.333333);prs.slide_height=Inches(7.5)
    prs.core_properties.author=AUTHOR;prs.core_properties.last_modified_by=AUTHOR;prs.core_properties.title=TITLE+' — '+SUBTITLE;prs.core_properties.subject='PFA — 4ème année IIR — EMSI — 2025–2026';prs.core_properties.keywords='ALF SAHEL MANAGEMENT, OCR, PFA';prs.core_properties.comments=''
    for i,sp in enumerate(SLIDES):
        sl=prs.slides.add_slide(prs.slide_layouts[6]);dark=sp['kind'] in ['cover','closing']
        rect(sl,0,0,13.333,7.5,NAVY if dark else WHITE);rect(sl,.0,.0,.16,7.5,TEAL)
        tx(sl,.55,.27,9,.3,'ALF SAHEL MANAGEMENT  /  PFA • EMSI • 2025–2026',11,SAND if dark else TEAL,True)
        tx(sl,12.12,.28,.65,.3,f'{i+1:02}',12,SAND if dark else GRAY)
        if not dark:tx(sl,.58,.79,12.1,.70,sp['title'],30,NAVY,True)
        footer=sp.get('footer','WALID MAATALLAOUI • Données de démonstration fictives')
        tx(sl,.60,7.10,12.1,.25,footer,9,SAND if dark else GRAY)
        if sp['kind']=='cover':
            tx(sl,.72,1.48,8.8,1.7,'ALF SAHEL\nMANAGEMENT',46,WHITE,True)
            tx(sl,.76,3.40,8.35,1.22,SUBTITLE,24,SAND)
            tx(sl,.77,5.14,9,.45,AUTHOR,25,WHITE,True)
            tx(sl,.77,5.78,8.6,.8,'Projet de Fin d’Année\n4ème année Ingénierie Informatique et Réseaux',17,WHITE)
            for k,(label,col) in enumerate([('DOC',TEAL),('OCR','2D615C'),('RH','927C56')]):
                rect(sl,10.18,1.60+k*1.42,2.30,1.10,col,radius=True);tx(sl,10.54,1.87+k*1.42,1.8,.5,label,29,WHITE,True)
        elif sp['kind'] in ['cards','closing']:
            cards=sp['cards'];n=len(cards);gap=.24;cw=(12.1-gap*(n-1))/n;yy=2.18
            if dark:tx(sl,.67,.97,12,1.0,sp['title'],34,WHITE,True);yy=2.54
            for j,(tag,head,body) in enumerate(cards):
                xx=.61+j*(cw+gap);rect(sl,xx,yy,cw,3.15,'264650' if dark else LIGHT,radius=True)
                tx(sl,xx+.23,yy+.24,cw-.46,.4,tag,13,SAND if dark else TEAL,True)
                tx(sl,xx+.23,yy+.91,cw-.46,1.10,head,24 if n<4 else 23,WHITE if dark else NAVY,True)
                tx(sl,xx+.23,yy+2.02,cw-.46,.96,body,17,WHITE if dark else GRAY)
            if dark:tx(sl,.68,6.14,11.9,.5,'Merci pour votre attention.  Questions ?',24,SAND)
        elif sp['kind']=='diagram':native_diagram(sl,sp['diagram'])
        elif sp['kind']=='screens':
            for j,(im,label) in enumerate(zip(sp['images'],sp['labels'])):
                xx=.60+j*6.2;tx(sl,xx,1.65,5.95,.45,label,20,TEAL,True);rect(sl,xx,2.20,5.92,4.3,LIGHT,radius=True);image_fit(sl,ASSETS/im,xx+.06,2.25,5.80,4.18)
        elif sp['kind']=='access':
            for j,(tag,head,body) in enumerate([('1','PROFIL','Rôle applicatif et fonctions transversales'),('2','DÉPARTEMENTS','Affectations, service et règles de repli'),('3','PROPRIÉTAIRE','Filtre supplémentaire pour certains profils')]):
                xx=.64+j*4.12;rect(sl,xx,1.93,3.83,2.58,LIGHT,radius=True);tx(sl,xx+.22,2.13,3.3,.60,tag,30,TEAL,True);tx(sl,xx+.22,2.83,3.3,.45,head,20,NAVY,True);tx(sl,xx+.22,3.45,3.3,.86,body,19,GRAY)
            rect(sl,.65,5.08,12.0,1.22,NAVY,radius=True);tx(sl,.94,5.30,11.4,.83,'Contrôles côté serveur\nL’accès à un département n’implique pas toujours l’accès à tous ses fichiers.',20,WHITE)
        elif sp['kind']=='results':
            for j,(n,label) in enumerate([('11','tests applicatifs¹'),('223','assertions'),('1','parcours navigateur')]):
                xx=.65+j*4.13;rect(sl,xx,1.9,3.83,1.7,LIGHT,radius=True);tx(sl,xx+.2,2.04,3.4,.85,n,43,TEAL,True);tx(sl,xx+.2,3.0,3.4,.4,label,19,NAVY)
            tx(sl,.7,4.0,5.7,.45,'VÉRIFIÉ LOCALEMENT',18,TEAL,True)
            tx(sl,.7,4.58,5.7,1.35,'Connexion et restrictions documentaires\nOCR sur image synthétique\nCongé : ordre et déduction unique testés',20,NAVY)
            tx(sl,7.0,4.0,5.7,.45,'À CONSOLIDER',18,TEAL,True)
            tx(sl,7.0,4.58,5.5,1.35,'Stockage privé et droits RH\nPDF scannés et concurrence\nAudit, sauvegardes et restauration',20,NAVY)
            tx(sl,.7,6.5,11.7,.35,'¹ Deux tests d’exemple inclus. Aucun gain d’efficacité ni taux OCR général mesuré.',12,GRAY)
        sl.notes_slide.notes_text_frame.text=f'Durée indicative : {sp["duration"]} secondes.\n\n'+sp['notes']
    prs.save(ROOT/'Presentation_WALID_MAATALLAOUI.pptx')

def build_guide():
    d=setup_doc();cover(d,True);d.add_page_break();d.add_paragraph('Préparer un oral de 12 à 15 minutes',style='Heading 1')
    total=sum(s['duration'] for s in SLIDES)
    d.add_paragraph(f'Le déroulé proposé représente environ {total//60} minutes et {total%60} secondes. Il comprend les explications des écrans ; une démonstration en direct doit remplacer une partie de ces explications pour rester dans le créneau. Les durées sont des repères de répétition, pas des mesures de performance de l’application.')
    d.add_paragraph('Présenter le cadre exact : PFA, quatrième année IIR, EMSI, 2025–2026. Employer WALID MAATALLAOUI pour l’auteur. Aucun nom d’encadrant, de membre du jury ou de campus n’est nécessaire. Ne pas inventer de période de stage ni d’expérience personnelle.')
    table(d,'Répartition indicative de l’oral',['Partie','Diapositives','Durée'],[['Cadrage','1 à 5','3 min 30'],['Conception','6 à 10','4 min 45'],['Interfaces / démonstration','11 à 13','3 min 10'],['Bilan et conclusion','14 à 15','1 min 50']])
    d.add_paragraph('Avant de commencer',style='Heading 2')
    for t in ['Tester le serveur et ouvrir les documents fictifs nécessaires.','Préparer les sessions par rôle sans afficher les mots de passe.','Vérifier l’affichage 16:9 et la lisibilité sur le projecteur.','Garder la présentation PDF ouverte comme solution de repli.','Répéter une fois avec un chronomètre et une fois avec les transitions.']:d.add_paragraph(t,style='List Bullet')
    for start in range(0,15,3):
        d.add_page_break();d.add_paragraph(f'Notes d’orateur — diapositives {start+1} à {min(start+3,15)}',style='Heading 1')
        for i in range(start,min(start+3,15)):
            sp=SLIDES[i];d.add_paragraph(f'{i+1:02}. {sp["title"]} — {sp["duration"]} s',style='Heading 3');d.add_paragraph(sp['notes'])
    d.add_page_break();d.add_paragraph('Démonstration : parcours de 3 minutes',style='Heading 1')
    d.add_paragraph('Ce parcours remplace les commentaires détaillés des diapositives 11 à 13. Il utilise des données fictives existantes et évite les opérations longues ou dépendantes d’une installation non vérifiée.')
    table(d,'Actions à montrer en direct',['Temps','Action','Message à faire passer'],[['0:00–0:30','Session préparée, accueil et menu','Un point d’accès aux documents et aux démarches'],['0:30–1:10','Département, liste, fiche et PDF','Classement et lien vers la source'],['1:10–1:50','Texte OCR et recherche','Texte préparé du seeder ≠ mesure OCR'],['1:50–2:30','Congés et états','Responsable, direction puis RH'],['2:30–3:00','Présences ou frais, retour au diaporama','Périmètre administratif et limites']])
    d.add_paragraph('Si une action échoue',style='Heading 2');d.add_paragraph('Revenir à la capture correspondante et expliquer le comportement attendu, sans annoncer que l’action vient de réussir. Éviter de modifier la configuration en public. Le test OCR réel peut être décrit à partir du scénario automatisé ; le reconnaître honnêtement vaut mieux qu’une démonstration improvisée sur un scan non vérifié.')
    d.add_paragraph('Pour montrer la chaîne de congé',style='Heading 2');d.add_paragraph('Préparer une demande fictive et des sessions distinctes pour les trois approbateurs. Vérifier les désignations avant l’oral. Une validation finale modifie le solde : employer une base de démonstration réservée à cet usage. Le parcours court peut se limiter à expliquer les états existants.')
    d.add_page_break();d.add_paragraph('Questions probables et réponses précises',style='Heading 1')
    qa=[('Pourquoi Laravel ?', 'Le projet utilise son organisation MVC, ses modèles Eloquent, ses sessions et ses vues Blade. Ces composants structurent la réalisation et les tests. Ce choix correspond au code actuel ; il ne repose pas sur une comparaison chiffrée avec d’autres frameworks.'),('Pourquoi SQLite et pas MySQL ?', 'SQLite est la base de la démonstration locale. Une configuration MySQL reste envisageable, mais ses migrations, vues et règles de dates n’ont pas reçu une validation équivalente dans ce projet.'),('OCR ou extraction PDF : quelle différence ?', 'Un PDF textuel fournit déjà des caractères que PDFParser peut lire. Une image nécessite une reconnaissance avec Tesseract. Un PDF scanné nécessite en plus une conversion en images.'),('Quelle précision OCR avez-vous obtenue ?', 'Aucun taux général n’a été mesuré. Le test réel vérifie ALF SAHEL et 1500 sur une image synthétique lisible. Les textes du seeder sont préparés pour la démonstration.'),('Les documents sont-ils totalement sécurisés ?', 'Les routes testées contrôlent les accès, mais le stockage public peut exposer les pièces si une URL directe est publiée. Le passage au stockage privé est prioritaire avant déploiement.'),('La validation est-elle complète ?', 'Non. Onze tests, dont deux exemples, et un parcours navigateur vérifient des scénarios précis. La concurrence, les PDF scannés, certaines règles RH et la charge demandent des essais supplémentaires.')]
    for q,a in qa:d.add_paragraph(q,style='Heading 3');d.add_paragraph(a)
    d.add_page_break();d.add_paragraph('Dernière répétition et formulations à retenir',style='Heading 1')
    for q,a in [('Les sauvegardes et l’audit sont-ils réalisés ?', 'Ils constituent des perspectives. Les dates de modification et les états métier ne forment pas un journal exhaustif ; l’archivage logique ne remplace pas une sauvegarde.'),('Y a-t-il une validation des documents ?', 'Le circuit à trois niveaux présenté concerne les congés. La plateforme ne possède pas de workflow général de validation documentaire.'),('Les données viennent-elles de salariés réels ?', 'La démonstration utilise des profils et des pièces fictifs. Les dates sont générées relativement à l’exécution du seeder.'),('Quel est le principal apport ?', 'Une plateforme cohérente qui relie documents, extraction et démarches, accompagnée de données reproductibles et de scénarios vérifiables.')]:d.add_paragraph(q,style='Heading 3');d.add_paragraph(a)
    d.add_paragraph('Vocabulaire conseillé',style='Heading 2');d.add_paragraph('Dire « vérifié dans ce scénario local », « données fictives », « extraction du texte existant », « OCR sur image » et « perspective à réaliser ». Éviter « totalement sécurisé », « précision de 100 % », « gain de productivité prouvé » ou « MySQL validé ».')
    d.add_paragraph('Source de contexte',style='Heading 2');d.add_paragraph('ALF SAHEL, présentation officielle : https://www.alfsahel.com/fr/quisommenous. Les autres constats techniques renvoient au rapport et aux fichiers du dépôt. Consultation : 7 septembre 2026.')
    d.save(ROOT/'sources'/'Guide_Oral_WALID_MAATALLAOUI.docx')

if __name__=='__main__':
    import sys
    if '--slides-only' in sys.argv:
        build_slides();print('PowerPoint mis à jour');raise SystemExit(0)
    for name,spec in DIAGRAMS.items():raster_diagram(name,spec)
    build_report();build_slides();build_guide()
    manifest={'report_editorial_pages':len(PAGES)+4,'slides':len(SLIDES),'oral_seconds':sum(s['duration'] for s in SLIDES),'author':AUTHOR,'report_words':sum(len(' '.join(p['paras']).split()) for p in PAGES),'originals':{}}
    for f in [Path('C:/Users/HP/Downloads/Rapport_PFE_Walid_Maatallaoui_EMSI.pdf'),Path('C:/Users/HP/Downloads/PP%20-%20Walid%20Maatallaoui%202025-2026%20sans%20encadrants%20jury.pptx')]:
        manifest['originals'][str(f)]=hashlib.sha256(f.read_bytes()).hexdigest()
    (CONTROL/'manifest.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2),encoding='utf-8')
    print(json.dumps(manifest,ensure_ascii=False,indent=2))
