<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('demandes')) {
            Schema::create('demandes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type');
                $table->string('status')->default('En attente');
            });
        }
        if (!Schema::hasTable('demandes_conge')) {
            Schema::create('demandes_conge', function (Blueprint $table) {
                $table->id();
                $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->text('motif')->nullable();
                $table->boolean('approuvé_responsable')->default(false);
                $table->boolean('approuvé_directeur')->default(false);
                $table->boolean('approuvé_rh')->default(false);
                // The existing workflow stores employee matricules here, not user IDs.
                $table->string('to_responsable_id')->nullable();
                $table->string('to_directeur_id')->nullable();
                $table->string('nom_pdf')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('shifts')) {
            Schema::create('shifts', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->time('start_time');
                $table->time('end_time');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
                $table->date('date');
                $table->string('status');
                $table->timestamps();
                $table->unique(['user_id', 'shift_id', 'date']);
            });
        }
        if (!Schema::hasTable('absences')) {
            Schema::create('absences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
                $table->date('date_demandé');
                $table->text('motif')->nullable();
                $table->string('piece_jointe')->nullable();
                $table->string('to_responsable_id')->nullable();
                $table->string('absence_type');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('service_user')) {
            Schema::create('service_user', function (Blueprint $table) {
                $table->foreignId('service_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->primary(['service_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_user');
        Schema::dropIfExists('absences');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('shifts');
        Schema::dropIfExists('demandes_conge');
        Schema::dropIfExists('demandes');
    }
};
