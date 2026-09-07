<?php

namespace Database\Seeders;

use App\Models\{Absence, Attendance, Demande, DepartmentAssignment, Frais, Service, Shift, UploadedFile, User};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash, Storage};

class ManagementDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Les données de démonstration sont réservées aux environnements local et testing.');
        }

        DB::transaction(function () {
            $services = collect(['administration_RH', 'Achat', 'comptabilite', 'logistique', 'controle_qualite', 'system_informatique'])
                ->mapWithKeys(fn ($name) => [$name => Service::firstOrCreate(['nomService' => $name])]);
            $accounts = [
                ['900001', 'Bennani', 'Walid', 'RH', 'administration_RH', 'Responsable des ressources humaines'],
                ['900002', 'El Amrani', 'Salma', 'directeur', 'administration_RH', 'Directrice des opérations'],
                ['900003', 'Idrissi', 'Yassine', 'responsable', 'Achat', 'Responsable des achats'],
                ['900004', 'Alaoui', 'Lina', 'ouvrier', 'logistique', 'Chargée de logistique'],
                ['900005', 'Mansouri', 'Omar', 'finance', 'comptabilite', 'Analyste financier'],
                ['900006', 'Tahiri', 'Ines', 'quality', 'controle_qualite', 'Chargée qualité'],
                ['900007', 'Berrada', 'Mehdi', 'Achat', 'Achat', 'Chargé des achats'],
                ['900008', 'Fassi', 'Aya', 'IT', 'system_informatique', 'Administratrice informatique'],
            ];
            $users = collect();
            foreach ($accounts as [$matricule, $nom, $prenom, $type, $service, $fonction]) {
                $email = 'demo.'.$matricule.'@alfsahel.example';
                $existing = User::where('matricule', $matricule)->first();
                if ($existing && $existing->email !== $email) {
                    throw new \RuntimeException("Le matricule de démonstration {$matricule} est déjà utilisé.");
                }
                // Re-running the seeder preserves account edits and changed passwords.
                $users->push(User::firstOrCreate(['email' => $email], [
                    'matricule' => $matricule, 'nom' => $nom, 'prénom' => $prenom,
                    'type' => $type, 'service' => $service, 'fonction' => $fonction,
                    'solde_conge' => 22.5, 'responsable_hiarchique' => '900003', 'directeur' => '900002',
                    'password' => Hash::make('AlfSahel@2026'),
                ]));
            }
            foreach ($users as $user) {
                $user->services()->syncWithoutDetaching([$services[$user->service]->id]);
                DepartmentAssignment::firstOrCreate(['user_id' => $user->id, 'department_name' => $user->service], [
                    'assigned_by' => $users->first()->id, 'assigned_at' => now(),
                ]);
            }
            foreach (['administration_RH', 'comptabilite'] as $department) {
                DepartmentAssignment::firstOrCreate(['user_id' => $users[2]->id, 'department_name' => $department], [
                    'assigned_by' => $users[0]->id, 'assigned_at' => now(),
                ]);
            }

            $shift = Shift::firstOrCreate(['name' => 'Journée'], ['start_time' => '08:00:00', 'end_time' => '17:00:00']);
            Shift::firstOrCreate(['name' => 'Matin'], ['start_time' => '06:00:00', 'end_time' => '14:00:00']);
            foreach ($users as $index => $user) {
                for ($day = 0; $day < 5; $day++) {
                    Attendance::firstOrCreate(['user_id' => $user->id, 'shift_id' => $shift->id, 'date' => today()->subDays($day)->toDateString()], [
                        'status' => ($index + $day) % 7 === 0 ? 'absent' : 'présent',
                    ]);
                }
                foreach (['Réunion de coordination', 'Visite fournisseur'] as $offset => $motif) {
                    Frais::firstOrCreate(['user_id' => $user->id, 'Justificatif' => 'DEMO-FRAIS-'.$user->matricule.'-'.$offset],
                        Frais::factory()->raw(['user_id' => $user->id, 'Justificatif' => 'DEMO-FRAIS-'.$user->matricule.'-'.$offset, 'Motif' => $motif, 'Date' => today()->subDays($index + $offset + 1)->toDateString()]));
                }
                $reference = 'DEMO-CONGE-'.$user->matricule;
                if (!$user->demandes()->whereHas('demandesConge', fn ($q) => $q->where('motif', $reference))->exists()) {
                    $status = ['En attente', 'Validé', 'Refusé'][$index % 3];
                    $demande = Demande::factory()->create(['user_id' => $user->id, 'status' => $status,
                        'raison_refus' => $status === 'Refusé' ? 'Période de forte activité — autre date à proposer.' : null]);
                    $demande->demandesConge()->create([
                        'start_date' => today()->addDays(7 + $index)->toDateString(),
                        'end_date' => today()->addDays(9 + $index)->toDateString(),
                        'motif' => $reference, 'autre' => 'Congé personnel — exemple de démonstration',
                        'to_responsable_id' => '900003', 'to_directeur_id' => '900002',
                        'approuvé_responsable' => $status === 'Validé',
                        'approuvé_directeur' => $status === 'Validé', 'approuvé_rh' => $status === 'Validé',
                    ]);
                }
            }

            foreach ($users->slice(3, 3)->values() as $index => $user) {
                $motif = 'DEMO-PERM-'.$user->matricule;
                if (!Absence::where('motif', $motif)->exists()) {
                    $demande = Demande::create(['user_id' => $user->id, 'type' => 'Permission d’absence', 'status' => ['En attente', 'Validé', 'Refusé'][$index]]);
                    $demande->absence()->create([
                        'date_demandé' => today()->addDays($index + 1)->toDateString(),
                        'absence_type' => ['Administrative', 'Personnelle', 'Médicale'][$index],
                        'motif' => $motif, 'to_responsable_id' => '900003',
                    ]);
                }
            }

            foreach ($services->keys() as $index => $department) {
                $owner = $users->firstWhere('service', $department);
                foreach (['Rapport', 'Facture', 'Bon de commande'] as $offset => $type) {
                    $path = 'demo/alf-sahel-'.$index.'-'.$offset.'.pdf';
                    if (UploadedFile::withTrashed()->where('path', $path)->exists()) { continue; }
                    $date = today()->subDays($index + $offset);
                    $title = $type.' — '.str_replace('_', ' ', $department);
                    $content = "ALF SAHEL MANAGEMENT\n{$title}\nDate : ".$date->format('d/m/Y')."\nRéférence : ASM-DEMO-{$index}{$offset}\nDocument fictif de démonstration.\nObjet : suivi des activités et coordination des équipes.";
                    Storage::disk('public')->put($path, Pdf::loadView('pdf.demo-document', compact('title', 'date', 'content'))->output());
                    UploadedFile::factory()->create([
                        'original_name' => $type.'-'.($index + 1).'-'.$date->format('Y-m-d').'.pdf',
                        'path' => $path, 'type' => $type, 'department' => $department, 'user_id' => $owner->id,
                        'description' => 'Document fictif pour la démonstration de la plateforme.',
                        'ocr_text' => $content, 'ocr_processed_at' => $date,
                        'created_at' => $date, 'updated_at' => $date,
                    ]);
                }
            }
        });
        $this->command?->info('Démonstration prête : 8 comptes, 6 départements et 18 PDF. Matricule RH : 900001.');
    }
}
