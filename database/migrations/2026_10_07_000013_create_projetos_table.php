<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->string('categoria')->nullable();
            $table->enum('status', ['em_andamento', 'concluido'])->default('em_andamento');
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('projetos'); }
};