<?php

use App\Models\{User, UploadedFile, Frais};
use Database\Seeders\ManagementDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Hash, Route, Storage};

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->withoutVite();
});

it('creates a repeatable demonstration with usable PDFs and current dates', function () {
    $this->seed(ManagementDemoSeeder::class);
    $user = User::where('matricule', '900001')->firstOrFail();
    $user->update(['password' => 'ChangedPassword123!']);
    $this->seed(ManagementDemoSeeder::class);
    expect(User::count())->toBe(8);
    expect(UploadedFile::count())->toBe(18);
    expect(Frais::count())->toBe(16);
    expect(Hash::check('ChangedPassword123!', $user->fresh()->password))->toBeTrue();
    $file = UploadedFile::first();
    expect(Storage::disk('public')->get($file->path))->toStartWith('%PDF');
    expect($file->created_at->year)->toBe(now()->year);
});

it('renders the main pages for demo roles', function () {
    $this->seed(ManagementDemoSeeder::class);
    foreach (['900001', '900003', '900004'] as $matricule) {
        $user = User::where('matricule', $matricule)->firstOrFail();
        $this->actingAs($user);
        foreach (['/home', '/files', '/demandes', '/notedefrais', '/Permissions_Absence'] as $path) {
            $this->get($path)->assertOk()->assertSee('ALF SAHEL');
        }
        $this->get(route('files.department', $user->service))->assertOk();
    }
    $this->actingAs(User::where('matricule', '900001')->firstOrFail());
    foreach (['/Annuaire', '/Annuaire/administration_RH', '/AbsDeclaration'] as $path) {
        $this->get($path)->assertOk();
    }
    $file = UploadedFile::first();
    foreach (['files.show', 'files.edit', 'files.ocr', 'files.viewSingle', 'files.downloadSingle'] as $route) {
        $this->get(route($route, $file))->assertOk();
    }
    $this->get(route('files.byType', ['type' => $file->type, 'department' => $file->department]))->assertOk();
    $this->postJson(route('files.ocr.process', $file))->assertOk()->assertJson(['success' => true]);
    $this->get(route('notedefrais.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('files.download.pdf', $file->type))->assertOk()->assertHeader('content-type', 'application/pdf');
});

it('submits an absence permission and lets HR decide it once', function () {
    $employee = User::factory()->create();
    $rh = User::factory()->rh()->create();
    $this->actingAs($employee)->post('/Permissions_Absence', [
        'date_demandé' => today()->addDay()->toDateString(), 'absence_type' => 'Administrative', 'motif' => 'Rendez-vous administratif',
    ])->assertSessionHasNoErrors();
    $absence = \App\Models\Absence::firstOrFail();
    $this->actingAs($rh)->put(route('absence.decide', $absence), ['status' => 'Validé'])->assertSessionHasNoErrors();
    expect($absence->demande->fresh()->status)->toBe('Validé');
    $this->put(route('absence.decide', $absence), ['status' => 'Refusé'])->assertStatus(409);
});

it('extracts text from an image using the installed OCR engine', function () {
    if (!is_file(config('pdfocr.tesseract_path'))) {
        $this->markTestSkipped('Tesseract is not installed on this machine.');
    }
    $user = User::factory()->create();
    $image = imagecreatetruecolor(1000, 230);
    imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
    $black = imagecolorallocate($image, 0, 0, 0);
    $font = 'C:/Windows/Fonts/arial.ttf';
    if (!is_file($font)) { $this->markTestSkipped('Test font unavailable.'); }
    imagettftext($image, 32, 0, 40, 85, $black, $font, 'ALF SAHEL MANAGEMENT');
    imagettftext($image, 28, 0, 40, 150, $black, $font, 'FACTURE 2026 - TOTAL 1500 DH');
    ob_start();
    imagepng($image);
    Storage::disk('public')->put('ocr-test.png', ob_get_clean());
    imagedestroy($image);
    $file = UploadedFile::factory()->create(['user_id' => $user->id, 'department' => $user->service, 'path' => 'ocr-test.png']);
    $response = $this->actingAs($user)->postJson(route('files.ocr.process', $file));
    $response->assertOk()->assertJson(['success' => true]);
    expect(mb_strtoupper($response->json('text')))->toContain('ALF SAHEL', '1500');
    expect($file->fresh()->ocr_processed_at)->not->toBeNull();
});

it('processes a leave request through its approval chain and debits the balance only once', function () {
    \Illuminate\Support\Facades\Mail::fake();
    $rh = User::factory()->rh()->create();
    $manager = User::factory()->responsable()->create();
    $director = User::factory()->create(['type' => 'directeur']);
    $employee = User::factory()->create(['solde_conge' => 20, 'responsable_hiarchique' => $manager->matricule, 'directeur' => $director->matricule]);
    $this->actingAs($employee)->post('/demandes', [
        'matricule' => $employee->matricule, 'date_debut' => today()->addDays(2)->toDateString(),
        'date_fin' => today()->addDays(3)->toDateString(), 'motif' => 'Congé personnel',
    ])->assertRedirect('/demandes')->assertSessionHasNoErrors()->assertSessionMissing('error');
    $leave = \App\Models\Demandes_conge::firstOrFail();
    $this->actingAs($rh)->put(route('demandeconge.update', $leave), ['accepted' => '1'])->assertForbidden();
    foreach ([$manager, $director, $rh] as $approver) {
        $this->actingAs($approver)->put(route('demandeconge.update', $leave), ['accepted' => '1'])->assertSessionMissing('error');
    }
    expect((float) $employee->fresh()->solde_conge)->toBe(18.0);
    expect($leave->fresh()->demande->status)->toBe('Validé');
    $this->put(route('demandeconge.update', $leave), ['accepted' => '1'])->assertStatus(409);
    $this->actingAs($employee)->get(route('demandeConge.downloadConge', $leave))->assertOk();
});

it('logs in using a matricule and rejects an invalid password', function () {
    $user = User::factory()->create(['password' => 'ValidPassword123!']);
    $this->post('/login', ['matricule' => $user->matricule, 'password' => 'incorrect'])->assertSessionHasErrors('matricule');
    $this->post('/login', ['matricule' => $user->matricule, 'password' => 'ValidPassword123!'])->assertRedirect('/home');
    $this->assertAuthenticatedAs($user);
});

it('protects documents and OCR from guests and other departments', function () {
    $file = UploadedFile::factory()->create(['department' => 'Achat']);
    $this->get(route('files.show', $file))->assertRedirect('/login');
    $this->get(route('files.downloadSingle', $file))->assertRedirect('/login');
    $this->actingAs(User::factory()->create(['service' => 'logistique']));
    $this->get(route('files.show', $file))->assertForbidden();
    $this->put(route('files.update', $file), ['type' => 'Rapport'])->assertForbidden();
    $this->post(route('files.ocr.process', $file))->assertForbidden();
    $this->getJson(route('files.search', 'all').'?search=DEMO')->assertJsonCount(0, 'results');
});

it('allows employees to change only their own password with the current password', function () {
    $user = User::factory()->create(['password' => 'OldPassword123!']);
    $this->actingAs($user)->put('/home/password', [
        'current_password' => 'wrong', 'new_password' => 'NewPassword123!', 'confirm_new_password' => 'NewPassword123!',
    ])->assertSessionHasErrors('current_password');
    $this->put('/home/password', [
        'current_password' => 'OldPassword123!', 'new_password' => 'NewPassword123!', 'confirm_new_password' => 'NewPassword123!',
    ])->assertSessionHasNoErrors();
    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();
});

it('has unique route names and existing controller actions', function () {
    $names = [];
    foreach (Route::getRoutes() as $route) {
        if ($name = $route->getName()) {
            expect($names)->not->toContain($name);
            $names[] = $name;
        }
        if ($controller = $route->getAction('controller')) {
            [$class, $method] = array_pad(explode('@', $controller), 2, '__invoke');
            expect(method_exists($class, $method))->toBeTrue("Missing action: {$controller}");
        }
    }
});
