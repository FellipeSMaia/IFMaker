<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('itens')) {
            return;
        }

        Schema::create('itens', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('patrimonio')->nullable()->unique();
            $table->enum('categoria', ['maquina', 'insumo', 'componente', 'ferramenta', 'materia prima']);
            $table->integer('quantidade');
            $table->enum('ativo', ['ativo', 'inativo', 'manutenção'])->default('ativo');
            $table->enum('disponibilidade', ['disponivel', 'exclusivo para uso local'])->default('disponivel');
            $table->text('descricao')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens');
    }
};