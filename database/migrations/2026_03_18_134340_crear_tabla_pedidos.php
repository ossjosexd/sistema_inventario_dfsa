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
    Schema::create('pedidos', function (Blueprint $table) {
    $table->id();
    $table->string('cliente');
    $table->decimal('largo_solicitado', 8, 2);
    $table->decimal('ancho_solicitado', 8, 2);
    $table->integer('cantidad_piezas');
    $table->date('fecha_pedido');
    $table->enum('estado', ['pendiente', 'cortado', 'entregado'])->default('pendiente');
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
