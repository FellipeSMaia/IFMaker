<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('emprestimos')) {
            return;
        }

        Schema::create('emprestimos', function (Blueprint $table): void {
            $table->id();
            $table->string('aluno_nome');
            $table->string('aluno_matricula');
            $table->foreignId('item_id')->constrained('itens')->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('quantidade');
            $table->dateTime('data_emissao');
            $table->dateTime('data_devolucao');
            $table->text('motivo');
            $table->enum('status', ['pendente', 'aprovado', 'negado', 'devolvido'])->default('pendente');
            $table->foreignId('solicitante_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprestimos');
    }
};
