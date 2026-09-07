from pathlib import Path
import sys,time,json
import win32com.client
ROOT=Path(__file__).resolve().parents[1]
results=json.loads((ROOT/'controle'/'export-office.json').read_text()) if '--slides-only' in sys.argv else {}
word=win32com.client.DispatchEx('Word.Application')
word.Visible=False;word.DisplayAlerts=0
try:
    for source,target in ([] if '--slides-only' in sys.argv else [(ROOT/'Rapport_WALID_MAATALLAOUI.docx',ROOT/'Rapport_WALID_MAATALLAOUI.pdf'),(ROOT/'sources'/'Guide_Oral_WALID_MAATALLAOUI.docx',ROOT/'Guide_Oral_WALID_MAATALLAOUI.pdf')]):
        doc=word.Documents.Open(str(source),ReadOnly=False,AddToRecentFiles=False)
        doc.Fields.Update()
        for toc in doc.TablesOfContents:toc.Update()
        for tof in doc.TablesOfFigures:tof.Update()
        doc.Repaginate();doc.Fields.Update();doc.Save()
        doc.ExportAsFixedFormat(str(target),17,OpenAfterExport=False,CreateBookmarks=1)
        results[source.name]={'pages':doc.ComputeStatistics(2)}
        print(source.name,results[source.name],flush=True)
        doc.Close(False)
finally:word.Quit()
pp=win32com.client.DispatchEx('PowerPoint.Application')
try:
    prs=pp.Presentations.Open(str(ROOT/'Presentation_WALID_MAATALLAOUI.pptx'),ReadOnly=False,Untitled=False,WithWindow=False)
    overflows=[]
    for slide in prs.Slides:
        for shape in slide.Shapes:
            if shape.HasTextFrame and shape.TextFrame.HasText:
                tr=shape.TextFrame.TextRange
                if tr.BoundHeight>shape.Height+2 or tr.BoundWidth>shape.Width+3:
                    overflows.append({'slide':slide.SlideIndex,'text':tr.Text,'shape_h':shape.Height,'text_h':tr.BoundHeight,'shape_w':shape.Width,'text_w':tr.BoundWidth})
    results['pptx_text_overflows']=overflows
    prs.SaveAs(str(ROOT/'Presentation_WALID_MAATALLAOUI.pdf'),32)
    results['slides']=prs.Slides.Count
    prs.Close()
finally:pp.Quit()
(ROOT/'controle'/'export-office.json').write_text(json.dumps(results,indent=2),encoding='utf-8')
print('Exports terminés',flush=True)
