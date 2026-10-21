<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->dropForeign(['solicitante_id']);
            $table->string('solicitante_type')->nullable()->after('solicitante_id');
        });

        DB::table('emprestimos')
            ->whereNotNull('solicitante_id')
            ->update(['solicitante_type' => User::class]);
    }

    public function down(): void
    {
        DB::table('emprestimos')
            ->where('solicitante_type', '!=', User::class)
            ->update(['solicitante_id' => null]);

        Schema::table('emprestimos', function (Blueprint $table): void {
            $table->dropColumn('solicitante_type');
            $table->foreign('solicitante_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }
};
