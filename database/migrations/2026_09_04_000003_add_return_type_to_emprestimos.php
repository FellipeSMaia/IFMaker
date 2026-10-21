<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->string('tipo_devolucao')->nullable()->after('quantidade_perdida');
        });
    }

    public function down(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->dropColumn('tipo_devolucao');
        });
    }
};
