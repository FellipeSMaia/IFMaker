<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeria_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->nullable()->constrained('eventos')->nullOnDelete();
            $table->string('caminho_foto');
            $table->string('legenda')->nullable();
            $table->date('data');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('galeria_fotos'); }
};