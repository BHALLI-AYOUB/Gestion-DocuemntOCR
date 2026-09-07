from pathlib import Path
import json,hashlib,re,zipfile
import pymupdf as fitz
from pptx import Presentation
from docx import Document
ROOT=Path(__file__).resolve().parents[1];C=ROOT/'controle';checks={}
manifest=json.loads((C/'manifest.json').read_text(encoding='utf-8'))
checks['originals_unchanged']=all(hashlib.sha256(Path(p).read_bytes()).hexdigest()==h for p,h in manifest['originals'].items())
checks['files']={}
for name,pages in [('Rapport_WALID_MAATALLAOUI.pdf',44),('Presentation_WALID_MAATALLAOUI.pdf',15),('Guide_Oral_WALID_MAATALLAOUI.pdf',10)]:
    file=ROOT/name;doc=fitz.open(file);texts=[p.get_text() for p in doc];full='\n'.join(texts)
    checks['files'][name]={'pages':len(doc),'expected_pages':pages,'no_empty_pages':all(len(t.strip())>30 for t in texts),'no_password':not re.search(r'AlfSahel@|ValidPassword|OldPassword|ChangedPassword',full),'no_field_error':not any(s in full for s in ['Erreur !','Error!','Aucune entrée de table','No table of figures']),'sha256':hashlib.sha256(file.read_bytes()).hexdigest()}
    assert len(doc)==pages,name
    assert checks['files'][name]['no_empty_pages'] and checks['files'][name]['no_password'] and checks['files'][name]['no_field_error'],name
prs=Presentation(ROOT/'Presentation_WALID_MAATALLAOUI.pptx')
checks['slide_count']=len(prs.slides);checks['notes_count']=sum(bool(s.notes_slide.notes_text_frame.text.strip()) for s in prs.slides)
checks['widescreen']=abs(prs.slide_width/prs.slide_height-16/9)<.001
checks['author']=prs.core_properties.author
checks['editable_diagram_shapes']=sum(len(prs.slides[i].shapes) for i in [6,7,8,9])
doc=Document(ROOT/'Rapport_WALID_MAATALLAOUI.docx');xml=doc.element.xml
checks['word_structured_headings']=sum(p.style.name in ['Heading 1','Heading 2'] for p in doc.paragraphs)
checks['word_automatic_fields']=all(s in xml for s in ['TOC','SEQ Figure','SEQ Tableau','PAGE']) or ('TOC' in xml and 'SEQ Figure' in xml and 'SEQ Tableau' in xml)
checks['no_tax_residue']=not json.loads((C/'inspection.json').read_text(encoding='utf-8'))['pptx']['forbidden_found']
export=json.loads((C/'export-office.json').read_text(encoding='utf-8'))
checks['ppt_text_overflows']=export.get('pptx_text_overflows',[])
assert checks['originals_unchanged'] and checks['notes_count']==15 and checks['widescreen'] and checks['no_tax_residue']
assert not checks['ppt_text_overflows'], checks['ppt_text_overflows']
(C/'final-check.json').write_text(json.dumps(checks,ensure_ascii=False,indent=2),encoding='utf-8')
print(json.dumps(checks,ensure_ascii=False,indent=2))
