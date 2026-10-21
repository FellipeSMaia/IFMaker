<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->enum('status', ['pendente', 'aprovado', 'negado', 'devolvido', 'cancelado'])
                ->default('pendente')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->enum('status', ['pendente', 'aprovado', 'negado', 'devolvido'])
                ->default('pendente')
                ->change();
        });
    }
};
