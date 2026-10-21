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
         Schema::create('movimentacoes_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('item_id')
                ->nullable()
                ->constrained('itens')
                ->nullOnDelete();

            // Mantém a identificação mesmo após excluir o item.
            $table->string('item_nome');
            $table->string('patrimonio')->nullable();

            $table->string('tipo');
            $table->text('descricao')->nullable();

            $table->json('dados_anteriores')->nullable();
            $table->json('dados_novos')->nullable();

            // Identificação do usuário no momento da operação.
            $table->string('usuario_nome')->nullable();

            $table->timestamps();

            $table->index(['tipo', 'created_at']);
            $table->index('patrimonio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacoes_itens');
    }
};
