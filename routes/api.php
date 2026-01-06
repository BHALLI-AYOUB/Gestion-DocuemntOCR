<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\DocumentController;

// Route pour traiter les scans
Route::post('/process-scan', [ScanController::class, 'processScan']);
// Route pour initialiser le scanner
Route::post('/scan/connect', [ScanController::class, 'initializeScanner']);