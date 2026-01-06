<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ScanController;
use App\Http\Middleware\IsRHmd;
use App\Http\Middleware\IsResponsable;
use App\Http\Middleware\IsRhOrResp;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DemandesController;
use App\Http\Controllers\DemandesCongeController;
use App\Http\Controllers\AnnuaireController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\DeclarationAbsController;
use App\Http\Middleware\isRespmd;
use App\Http\Middleware\CheckAnyRole;
use App\Http\Controllers\NotefraisController;
use App\Http\Controllers\NoteDeFraisController;
use App\Http\Controllers\FileController;

Route::get('/', function () {
    return view('auth.login');
});

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
use App\Http\Controllers\AttendanceController;

// Routes pour OCR
Route::post('/files/ocr/batch/{department}', [FileController::class, 'batchProcessOcr'])->name('files.ocr.batch');
Route::post('/files/ocr/process/{fileId}', [FileController::class, 'processOcrForFile'])->name('files.ocr.process');

// Routes pour recherche
Route::get('/files/search/{department}', [FileController::class, 'searchInFiles'])->name('files.search');

// Routes pour archivage/restauration
Route::delete('/files/archive/{id}', [FileController::class, 'destroy'])->name('files.destroy');
Route::post('/files/restore/{id}', [FileController::class, 'restore'])->name('files.restore');

// Routes pour la gestion des fichiers et départements
Route::middleware('auth')->group(function () {
    // Route principale des fichiers
    Route::get('/files', [FileController::class, 'index'])->name('files.index');
    
    // Route pour afficher un département spécifique
    Route::get('/files/department/{department}', [FileController::class, 'showDepartment'])->name('files.department');
    
    // *** ROUTES MANQUANTES - AJOUTÉES ICI ***
    // Route pour affecter un département (POST) - nom correct
    Route::post('/files/assign-department', [FileController::class, 'assignDepartment'])->name('file.depart.assign');
    
    // Route pour créer un département (POST) - nom correct  
    Route::post('/files/create-department', [FileController::class, 'storeDepart'])->name('file.depart.store');
    
    // Route pour supprimer une affectation de département
    Route::delete('/files/remove-assignment', [FileController::class, 'removeDepartmentAssignment'])->name('files.remove-assignment');
    
    // Route pour obtenir les affectations d'un département (AJAX)
    Route::get('/files/department-assignments/{department}', [FileController::class, 'getDepartmentAssignments'])->name('files.department-assignments');
    Route::get('/departments/{department}/users', [FileController::class, 'getUsersByDepartment'])->name('departments.users');
    
    // Route pour afficher les utilisateurs d'un département
    Route::get('/files/department-users/{department}', [FileController::class, 'showDepartmentUsers'])->name('files.department-users');
});

Route::middleware('auth')->group(function () {
    // Gestion des fichiers - routes supplémentaires
    Route::prefix('files')->group(function() {
        // Ces routes sont maintenant définies ci-dessus avec les bons noms
        Route::get('/get-users-by-department/{department}', [FileController::class, 'getUsersByDepartment']);
    });

    // Gestion de l'annuaire
    Route::prefix('annuaire')->group(function() {
        Route::post('/create-department', [AnnuaireController::class, 'storeDepart'])
            ->name('annuaire.depart.store');
    });
});

// Route pour récupérer les utilisateurs d'un département
Route::get('/departments/{department}/users', [FileController::class, 'getDepartmentUsers'])->name('departments.users');

// Route pour récupérer le nombre d'utilisateurs d'un département
Route::get('/departments/{department}/users/count', [FileController::class, 'getDepartmentUsersCount'])->name('departments.users.count');

Route::middleware('auth')->group(function () {
    Route::put('/home/updateEmail', [HomeController::class, 'updateEmail'])->name('home.update');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::put('/home/update-picture', [HomeController::class, 'updatePicture'])->name('profile.updatePicture');
    Route::get('/home/profiles_imgs/{filename}', [HomeController::class ,'getProfileImage'])->name('profile.image');
    Route::delete('/home/delete-picture', [HomeController::class,'deleteProfilePicture'])->name('home.delete.picture');

    Route::get('/demandes', [DemandesController::class, 'index'])->name('demandes.index');
    Route::post('/demandes', [DemandesCondeController::class, 'store'])->name('demandesconge.store');
    Route::put('/demandes/{demande_id}/decide', [DemandesCongeController::class, 'update'])->name('demandeconge.update');
    Route::get('/demandes/download/{dc_id}', [DemandesCongeController::class, 'downloadConge'])->name('demandeConge.downloadConge');

    //Absence
    Route::get('/Permissions_Absence', [AbsenceController::class, 'index'])->name('absence.index');
    Route::post('/process-scan', [ScanController::class, 'processScan']);

    // Note de frais routes
    Route::get('/notedefrais', [NotefraisController::class, 'index'])->name('notedefrais.index');
    Route::post('/notedefrais', [NotefraisController::class, 'ajouter_note'])->name('notedefrais.ajouter');
    Route::post('/notedefrais', [NotefraisController::class, 'store'])->name('notedefrais.store');
    Route::post('/notedefrais/ajouter', [NotefraisController::class, 'store'])->name('notedefrais.ajouter');
    Route::delete('/notedefrais/{id}', [NotefraisController::class, 'destroy'])->name('notedefrais.destroy');
    Route::get('/notedefrais/pdf', [NotefraisController::class, 'downloadPdf'])->name('notedefrais.pdf');

    Route::middleware(['isResp'])->group(function () {
        Route::post('/notedefrais/{id}/validate', [NotefraisController::class, 'validateFrais'])->name('notedefrais.validate');
    });

    Route::middleware(['isRh'])->group(function () {
        Route::post('/notedefrais/{id}/approve', [NotefraisController::class, 'approveFrais'])->name('notedefrais.approve');
    });
});

Route::prefix('files')->group(function() {
    Route::get('/department/{department}', [FileController::class, 'showDepartment'])
         ->name('files.department');
          
    Route::get('/view/{id}', [FileController::class, 'viewSingle'])->name('files.viewSingle');
    Route::get('/download/{id}', [FileController::class, 'downloadSingle'])->name('files.downloadSingle');
    Route::get('/zip/{type}', [FileController::class, 'downloadZip'])->name('files.downloadZip');
    Route::get('/department/{department}/{type}', [FileController::class, 'showByType'])
         ->name('files.byType');

    Route::get('/', [FileController::class, 'index'])->name('files.index');
    Route::get('/file/{file}', [FileController::class, 'showFile'])->name('files.show');
    Route::get('/file/{file}/edit', [FileController::class, 'edit'])->name('files.edit');
    Route::put('/file/{file}', [FileController::class, 'update'])->name('files.update');
    Route::delete('/file/{file}', [FileController::class, 'destroy'])->name('files.destroy');
    Route::post('/file/{file}/restore', [FileController::class, 'restore'])->name('files.restore');
    Route::get('/fichiers/types/{type}', [FileController::class, 'showByType'])->name('files.byType');
    Route::get('/fichiers/types/{type}/pdf', [FileController::class, 'downloadPdf'])->name('files.download.pdf');
    Route::post('/files/{department}/upload', [FileController::class, 'uploadFile'])
         ->name('annuaire.upload.file');
    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::get('/files/{id}/view', [FileController::class, 'viewSingle'])->name('files.viewSingle');
    Route::get('/files/{id}/download', [FileController::class, 'downloadSingle'])->name('files.downloadSingle');
    Route::get('/files/zip/{type}', [FileController::class, 'downloadZip'])->name('files.downloadZip');
});

Route::match(['get','post'], '/files/{file}/ocr', [FileController::class, 'ocrFile'])
     ->name('files.ocr');

Route::post('/annuaire/{depart}/upload-file', [AnnuaireController::class, 'uploadFile'])  ->name('annuaire.upload.file');

//Annuaire routes
Route::middleware('auth')->group(function () {
    Route::middleware(IsRHmd::class)->group(function () {
        Route::get('/AbsDeclaration', [AttendanceController::class, 'index'])->name('absenceDec.index');
        Route::post('/AbsDeclaration/store', [AttendanceController::class, 'store'])->name('absenceDec.store');
    });

    Route::middleware(IsRHmd::class)->group(function () {
        Route::get('/Annuaire', [AnnuaireController::class, 'index'])->name('annuaire.index');
        Route::get('/Annuaire/{depart}', [AnnuaireController::class, 'showDepartment'])->name('annuaire.depart');
        Route::get('/Annuaire/{depart}/{employee_nom}/{employee_id}', [AnnuaireController::class,'showEmployee'])->name('annuaire.employee');
        Route::post('/Annuaire/create-department', [AnnuaireController::class,'storeDepart'])->name('annuaire.depart.store');
        Route::put('/Annuaire/update/{employee_id}', [AnnuaireController::class, 'updateEmp'])->name('annuaire.employee.update');
        Route::put('/Annuaire/updatePass/{employee_id}', [AnnuaireController::class, 'changePassword'])->name('annuaire.employee.changePassword');
        Route::delete('/Annuaire/delete/{employee_id}', [AnnuaireController::class, 'destroyEmp'])->name('annuaire.employee.destroy');
        Route::post('/Annuaire/{depart}/register', [AnnuaireController::class, 'storeEmployee'])->name('annuaire.employee.register');
        Route::get('/{department}/{type}', [FileController::class, 'showByType'])
             ->name('files.showType');
    });
});

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/home');
    } else {
        return view('auth.login');
    }
});