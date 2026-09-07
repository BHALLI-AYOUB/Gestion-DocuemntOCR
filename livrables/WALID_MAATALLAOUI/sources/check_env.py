import sys, importlib, pathlib
for m in ['docx','pptx','fitz','win32com.client','PIL']:
    try: importlib.import_module(m); print(m, 'OK')
    except Exception as e: print(m, str(e))
print(sys.executable)
print(list(pathlib.Path('storage/app').glob('*.png')))
