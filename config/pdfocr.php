<?php

return [
    'tesseract_path' => env('TESSERACT_PATH', 'C:\Program Files\Tesseract-OCR\tesseract.exe'),
    'tessdata_path' => env('TESSERACT_DATA', 'C:\Program Files\Tesseract-OCR\tessdata'),
    'temp_directory' => storage_path('app/public/temp_pdf_images'),
    'resolution' => 300,
    'languages' => explode(',', env('OCR_LANGUAGES', 'fra')),
];