<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratorio_itens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inventario_id')
                ->constrained('itens')
                ->cascadeOnDelete();
            $table->string('imagem_path')->nullable();
            $table->text('especificacoes_tecnicas')->nullable();
            $table->timestamps();

            $table->unique('inventario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratorio_itens');
    }
};
