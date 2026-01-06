<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Imagick;
use thiagoalessio\TesseractOCR\TesseractOCR;

class ScanController extends Controller
{
    public function processScan(Request $request)
    {
        $request->validate([
            'scanned_data' => 'required|string',
        ]);

        try {
            // Décoder les données base64
            $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->scanned_data));
            
            // Sauvegarder temporairement
            $fileName = 'temp/scans/scan_'.time().'.jpg';
            Storage::put($fileName, $fileData);
            $filePath = storage_path('app/'.$fileName);

            // Traitement OCR
            $text = (new TesseractOCR($filePath))
                ->lang('fra')
                ->run();

            // Nettoyer le fichier temporaire
            Storage::delete($fileName);

            // Détection du type
            $documentType = $this->detectDocumentType($text);

            return response()->json([
                'success' => true,
                'type' => $documentType,
                'preview' => strlen($text) > 200 ? substr($text, 0, 200).'...' : $text,
                'full_text' => $text
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de traitement: '.$e->getMessage()
            ], 500);
        }
    }

    private function detectDocumentType($text)
    {
        $text = strtolower($text);
        
        if (preg_match('/facture|invoice/i', $text)) return 'Facture';
        if (preg_match('/bon de commande|bc|b\.c/i', $text)) return 'BC';
        if (preg_match('/bon de réception|br|b\.r/i', $text)) return 'BR';
        if (preg_match('/cnss|c\.n\.s\.s/i', $text)) return 'CNSS';
        if (preg_match('/curriculum vitae|cv/i', $text)) return 'CV';
        
        return 'Autre';
    }
}