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
        Schema::create('despesas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained();

            $table->foreignId('credit_card_id')
                ->nullable()
                ->constrained('credit_cards');

            $table->decimal('valor', 10, 2);

            $table->date('data');

            $table->string('descricao')->nullable();

            $table->boolean('recorrencia')->default(false);

            $table->enum('status', ['pendente', 'pago', 'vencido'])
                ->default('pendente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('despesas');
    }
};
