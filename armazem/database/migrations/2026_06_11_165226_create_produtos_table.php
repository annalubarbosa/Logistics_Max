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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('fabricante');
            $table->decimal('preco', 10, 2)->default(0.00);
            $table->integer('quantidade');
            $table->integer('estoque_minimo')->default(10);
            $table->decimal('peso', 10, 2)->default(0);
            $table->decimal('dimensoes_carga', 10, 2)->default(0);
            $table->string('destino');
            $table->enum('status', ['recebido', 'processado', 'expedido']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
