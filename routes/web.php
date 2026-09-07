<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AnnuaireController;
use App\Http\Controllers\DemandesController;
use App\Http\Controllers\DemandesCongeController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\NotefraisController;
use App\Http\Controllers\ScanController;

Route::get('/', fn () => auth()->check() ? redirect()->route('home') : redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::put('/home/updateEmail', [HomeController::class, 'updateEmail'])->name('home.update');
    Route::put('/home/password', [HomeController::class, 'updatePassword'])->name('home.password');
    Route::put('/home/update-picture', [HomeController::class, 'updatePicture'])->name('profile.updatePicture');
    Route::get('/home/profiles_imgs/{filename}', [HomeController::class, 'getProfileImage'])->name('profile.image');
    Route::delete('/home/delete-picture', [HomeController::class, 'deleteProfilePicture'])->name('home.delete.picture');

    Route::get('/demandes', [DemandesController::class, 'index'])->name('demandes.index');
    Route::post('/demandes', [DemandesCongeController::class, 'store'])->name('demandesconge.store');
    Route::put('/demandes/{demande_id}/decide', [DemandesCongeController::class, 'update'])->name('demandeconge.update');
    Route::get('/demandes/download/{dc_id}', [DemandesCongeController::class, 'downloadConge'])->name('demandeConge.downloadConge');
    Route::get('/Permissions_Absence', [AbsenceController::class, 'index'])->name('absence.index');
    Route::post('/Permissions_Absence', [AbsenceController::class, 'store'])->name('absence.store');
    Route::put('/Permissions_Absence/{absence}', [AbsenceController::class, 'decide'])->middleware('isRh')->name('absence.decide');
    Route::post('/process-scan', [ScanController::class, 'processScan']);

    Route::get('/notedefrais', [NotefraisController::class, 'index'])->name('notedefrais.index');
    Route::post('/notedefrais', [NotefraisController::class, 'store'])->name('notedefrais.store');
    Route::post('/notedefrais/ajouter', [NotefraisController::class, 'store'])->name('notedefrais.ajouter');
    Route::get('/notedefrais/pdf', [NotefraisController::class, 'downloadPdf'])->name('notedefrais.pdf');
    Route::delete('/notedefrais/{id}', [NotefraisController::class, 'destroy'])->name('notedefrais.destroy');
    Route::post('/notedefrais/{id}/validate', [NotefraisController::class, 'validateFrais'])->middleware('isResp')->name('notedefrais.validate');
    Route::post('/notedefrais/{id}/approve', [NotefraisController::class, 'approveFrais'])->middleware('isRh')->name('notedefrais.approve');

    Route::prefix('files')->group(function () {
        Route::get('/', [FileController::class, 'index'])->name('files.index');
        Route::get('/department/{department}', [FileController::class, 'showDepartment'])->name('files.department');
        Route::get('/department-users/{department}', [FileController::class, 'showDepartmentUsers'])->name('files.department-users');
        Route::get('/get-users-by-department/{department}', [FileController::class, 'getUsersByDepartment']);
        Route::get('/view/{id}', [FileController::class, 'viewSingle'])->name('files.viewSingle');
        Route::get('/download/{id}', [FileController::class, 'downloadSingle'])->name('files.downloadSingle');
        Route::get('/zip/{type}', [FileController::class, 'downloadZip'])->name('files.downloadZip');
        Route::get('/fichiers/types/{type}', [FileController::class, 'showByType'])->name('files.byType');
        Route::get('/fichiers/types/{type}/pdf', [FileController::class, 'downloadPdf'])->name('files.download.pdf');
        Route::get('/file/{file}', [FileController::class, 'showFile'])->name('files.show');
        Route::get('/file/{file}/edit', [FileController::class, 'edit'])->name('files.edit');
        Route::put('/file/{file}', [FileController::class, 'update'])->name('files.update');
        Route::delete('/file/{file}', [FileController::class, 'destroy'])->name('files.destroy');
        Route::post('/file/{id}/restore', [FileController::class, 'restore'])->name('files.restore');
        Route::post('/files', [FileController::class, 'store'])->name('files.store');
        Route::get('/search/{department}', [FileController::class, 'searchInFiles'])->name('files.search');
        Route::match(['get', 'post'], '/{file}/ocr', [FileController::class, 'ocrFile'])->name('files.ocr');
        Route::post('/ocr/process/{fileId}', [FileController::class, 'processOcrForFile'])->name('files.ocr.process');
        Route::post('/ocr/batch/{department}', [FileController::class, 'batchProcessOcr'])->name('files.ocr.batch');
        Route::middleware('isRh')->group(function () {
            Route::post('/assign-department', [FileController::class, 'assignDepartment'])->name('file.depart.assign');
            Route::post('/create-department', [FileController::class, 'storeDepart'])->name('file.depart.store');
            Route::delete('/remove-assignment', [FileController::class, 'removeDepartmentAssignment'])->name('files.remove-assignment');
            Route::get('/department-assignments/{department}', [FileController::class, 'getDepartmentAssignments'])->name('files.department-assignments');
        });
    });
    Route::get('/departments/{department}/users', [FileController::class, 'getDepartmentUsers'])->name('departments.users');
    Route::get('/departments/{department}/users/count', [FileController::class, 'getDepartmentUsersCount'])->name('departments.users.count');
    Route::post('/annuaire/{depart}/upload-file', [AnnuaireController::class, 'uploadFile'])->name('annuaire.upload.file');

    Route::middleware('isRh')->group(function () {
        Route::get('/AbsDeclaration', [AttendanceController::class, 'index'])->name('absenceDec.index');
        Route::post('/AbsDeclaration/store', [AttendanceController::class, 'store'])->name('absenceDec.store');
        Route::get('/Annuaire', [AnnuaireController::class, 'index'])->name('annuaire.index');
        Route::post('/Annuaire/create-department', [AnnuaireController::class, 'storeDepart'])->name('annuaire.depart.store');
        Route::get('/Annuaire/{depart}', [AnnuaireController::class, 'showDepartment'])->name('annuaire.depart');
        Route::get('/Annuaire/{depart}/{employee_nom}/{employee_id}', [AnnuaireController::class, 'showEmployee'])->name('annuaire.employee');
        Route::put('/Annuaire/update/{employee_id}', [AnnuaireController::class, 'updateEmp'])->name('annuaire.employee.update');
        Route::put('/Annuaire/updatePass/{employee_id}', [AnnuaireController::class, 'changePassword'])->name('annuaire.employee.changePassword');
        Route::delete('/Annuaire/delete/{employee_id}', [AnnuaireController::class, 'destroyEmp'])->name('annuaire.employee.destroy');
        Route::post('/Annuaire/{depart}/register', [AnnuaireController::class, 'storeEmployee'])->name('annuaire.employee.register');
    });
    Route::get('/{department}/{type}', [FileController::class, 'showDepartmentType'])->name('files.showType');
});
