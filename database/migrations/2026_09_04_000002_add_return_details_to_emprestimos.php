<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->unsignedInteger('quantidade_devolvida')->nullable()->after('quantidade');
            $table->unsignedInteger('quantidade_perdida')->nullable()->after('quantidade_devolvida');
            $table->text('observacoes_devolucao')->nullable()->after('motivo');
            $table->foreignId('item_substituto_id')->nullable()->after('item_id')->constrained('itens')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->dropForeign(['item_substituto_id']);
            $table->dropColumn([
                'quantidade_devolvida',
                'quantidade_perdida',
                'observacoes_devolucao',
                'item_substituto_id',
            ]);
        });
    }
};
