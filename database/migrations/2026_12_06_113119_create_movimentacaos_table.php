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
        Schema::create('movimentacaos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produto_id')->constrained()->restrictOnDelete();
            $table->string('tipo');
            $table->unsignedInteger('quantidade');
            $table->date('data');
            $table->text('observacao')->nullable();
            $table->timestamps();

            $table->index('produto_id', 'data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacaos');
    }
};
