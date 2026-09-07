<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('demandes_conge', function (Blueprint $table) {
            // $table->integer('to_respnsable_id');
            // $table->integer('to_directeur_id');
        });
        
        $columns = [
            'matricule', 'nom', 'prénom', 'fonction', 'service', 'type',
            'solde_conge', 'responsable_hiarchique',
        ];
        foreach ($columns as $column) {
            if (!Schema::hasColumn('users', $column)) {
                Schema::table('users', function (Blueprint $table) use ($column) {
                    if ($column === 'matricule') {
                        $table->string($column)->nullable()->unique();
                    } elseif ($column === 'solde_conge') {
                        $table->float($column)->default(0);
                    } else {
                        $table->string($column)->nullable();
                    }
                });
            }
        }
    }
};
