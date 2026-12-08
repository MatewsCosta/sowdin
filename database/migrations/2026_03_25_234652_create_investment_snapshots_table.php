<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('investment_snapshots', function (Blueprint $table) {
        $table->id();

        $table->foreignId('investment_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->decimal('valor_atual', 12, 2);

        $table->date('data');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investment_snapshots');
    }
};
