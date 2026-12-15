<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matriculas_table', function(Blueprint $table){
            $table->id();
            $table->foreignId('estudiante_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('modulo_formativo_id')->unique()->constrained('modulos_formativos')->cascadeOnDelete();
            $table->unique(['estudiante_id', 'modulo_formativo_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matriculas_table');
    }
};
