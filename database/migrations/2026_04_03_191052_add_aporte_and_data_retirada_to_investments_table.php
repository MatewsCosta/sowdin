<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investments', function (Blueprint $table) {

            $table->decimal('aporte', 12, 2)->nullable()->after('valor_inicial');

            $table->date('data_retirada')->nullable()->after('data_inicio');

        });
    }

    public function down(): void
    {
        Schema::table('investments', function (Blueprint $table) {

            $table->dropColumn(['aporte', 'data_retirada']);

        });
    }
};