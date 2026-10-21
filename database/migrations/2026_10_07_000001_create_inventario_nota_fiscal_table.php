<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_nota_fiscal', function (Blueprint $table) {
            $table->foreignId('item_id')->constrained('itens')->cascadeOnDelete();
            $table->foreignId('nota_fiscal_id')->constrained('notas_fiscais')->cascadeOnDelete();
            $table->primary(['item_id', 'nota_fiscal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario_nota_fiscal');
    }
};