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
        Schema::create('investments', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->string('tipo'); // renda_fixa, renda_variavel, etc
        $table->decimal('valor_inicial', 12, 2)->default(0);
        $table->date('data_inicio');
        $table->decimal('taxa', 5, 2)->nullable();
        $table->string('indexador')->nullable();
        $table->string('cor')->nullable(); // UI
        $table->boolean('ativo')->default(true);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
