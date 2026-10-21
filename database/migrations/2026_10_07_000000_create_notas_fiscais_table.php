<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas_fiscais', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->nullable();
            $table->string('chave_acesso', 44)->nullable()->unique();
            $table->string('fornecedor');
            $table->decimal('valor', 12, 2)->default(0);
            $table->string('caminho_arquivo')->nullable();
            $table->date('data_emissao');
            $table->date('data_expiracao');
            $table->enum('status', ['ativa', 'arquivada'])->default('ativa');
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas_fiscais');
    }
};