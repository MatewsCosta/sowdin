<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metas', function (Blueprint $table) {

            // ✅ UTF8MB4 PARA EMOJIS
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->id();

            // MULTI-TENANT
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('name');

            $table->text('descricao')
                ->nullable();

            $table->decimal(
                'valor_alvo',
                15,
                2
            );

            $table->decimal(
                'valor_atual',
                15,
                2
            )->default(0);

            $table->date('prazo');

            $table->enum('prioridade', [
                'baixa',
                'media',
                'alta'
            ])->default('media');

            // ✅ EMOJIS
            $table->string('icone')
                ->nullable();

            $table->string('cor')
                ->nullable();

            $table->boolean('concluida')
                ->default(false);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metas');
    }
};