<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('access_level', ['admin', 'gestor_geral', 'gestor', 'atendente', 'usuario'])->default('usuario');
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('can_create_ticket')->default(true);
            $table->boolean('can_triage')->default(false);
            $table->boolean('can_transfer')->default(false);
            $table->boolean('can_update_ticket')->default(false);
            $table->boolean('can_change_priority')->default(false);
            $table->boolean('can_reassign')->default(false);
            $table->boolean('can_approve')->default(false);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
