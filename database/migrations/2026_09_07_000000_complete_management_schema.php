<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Correct the misencoded first-name column found in early local databases.
        if (Schema::hasColumn('users', 'prÃ©nom')) {
            if (!Schema::hasColumn('users', 'prénom')) {
                Schema::table('users', fn (Blueprint $table) => $table->renameColumn('prÃ©nom', 'prénom'));
            } else {
                DB::table('users')->whereNull('prénom')->update(['prénom' => DB::raw('"prÃ©nom"')]);
            }
        }
        if (!Schema::hasColumn('users', 'profile_picture')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('profile_picture')->nullable());
        }
        // Legacy installations used separate first/last names without a name column.
        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', fn (Blueprint $table) => $table->string('name')->nullable()->change());
        }
        if (!Schema::hasColumn('uploaded_files', 'ocr_text')) {
            Schema::table('uploaded_files', fn (Blueprint $table) => $table->longText('ocr_text')->nullable());
        }
        if (!Schema::hasColumn('uploaded_files', 'ocr_processed_at')) {
            Schema::table('uploaded_files', fn (Blueprint $table) => $table->timestamp('ocr_processed_at')->nullable());
        }
        $foreignKeys = collect(Schema::getForeignKeys('department_assignments'))->pluck('columns')->flatten();
        foreach (['user_id', 'assigned_by'] as $column) {
            if (!$foreignKeys->contains($column)) {
                Schema::table('department_assignments', fn (Blueprint $table) => $table->foreign($column)->references('id')->on('users')->cascadeOnDelete());
            }
        }
        // Restore the reporting view used by the leave pages on both supported databases.
        if (!collect(Schema::getViews())->contains('name', 'dcinfo') && !Schema::hasTable('dcinfo')) {
            $days = DB::getDriverName() === 'sqlite'
                ? 'CAST(julianday(c.end_date) - julianday(c.start_date) + 1 AS INTEGER)'
                : 'DATEDIFF(c.end_date, c.start_date) + 1';
            DB::statement("CREATE VIEW dcinfo AS SELECT c.id, d.id AS d_id, d.user_id,
                u.nom, u.prénom, u.matricule, u.service, u.fonction, u.solde_conge,
                c.start_date, c.end_date, c.motif, c.Autre, c.nom_pdf,
                c.to_responsable_id AS to_resp, c.to_directeur_id AS to_dir,
                c.approuvé_responsable AS v_resp, c.approuvé_directeur AS v_dir,
                c.approuvé_rh AS v_rh, d.status, d.raison_refus,
                d.created_at, d.created_at AS dcreated_at, d.updated_at, {$days} AS nj_decompter
                FROM demandes_conge c JOIN demandes d ON d.id = c.demande_id
                JOIN users u ON u.id = d.user_id");
        }
    }

    public function down(): void
    {
        // Preserve legacy columns and reporting views: existing installations may own them.
    }
};
