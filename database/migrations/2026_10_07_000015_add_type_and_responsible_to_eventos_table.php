<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->enum('tipo', ['inventario', 'manutencao', 'reserva', 'treinamento'])->default('treinamento')->after('subtitulo');
            $table->string('responsavel')->nullable()->after('local');
        });
    }

    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn(['tipo', 'responsavel']);
        });
    }
};