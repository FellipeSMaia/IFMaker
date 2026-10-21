<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('subtitulo')->nullable();
            $table->text('descricao')->nullable();
            $table->dateTime('data_inicio');
            $table->dateTime('data_fim')->nullable();
            $table->string('local')->nullable();
            $table->enum('status', ['inscricoes_abertas', 'em_breve', 'acontecendo', 'encerrado'])->default('em_breve');
            $table->string('link_externo')->nullable();
            $table->string('imagem_capa')->nullable();
            $table->unsignedInteger('participacoes')->default(0);
            $table->unsignedInteger('alunos_envolvidos')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('eventos'); }
};