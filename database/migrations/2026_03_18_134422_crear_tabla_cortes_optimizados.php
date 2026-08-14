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
    Schema::create('cortes_optimizados', function (Blueprint $table) {
    $table->id();
    $table->foreignId('rollo_id')->constrained('rollos');
    $table->foreignId('pedido_id')->constrained('pedidos');
    $table->decimal('largo_corte', 8, 2);
    $table->decimal('ancho_corte', 8, 2);
    $table->integer('cantidad');
    $table->decimal('desperdicio_metros', 8, 2);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
