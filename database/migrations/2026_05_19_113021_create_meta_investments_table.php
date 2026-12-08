<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meta_investments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('meta_id')
                ->constrained('metas')
                ->onDelete('cascade');

            $table->foreignId('investment_id')
                ->constrained('investments')
                ->onDelete('cascade');

            // opcional
            $table->decimal(
                'percentual',
                5,
                2
            )->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meta_investments');
    }
};