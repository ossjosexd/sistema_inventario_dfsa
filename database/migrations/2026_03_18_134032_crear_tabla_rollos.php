<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rollos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('tipo_material');
            $table->decimal('largo_metros', 8, 2); // en metros
            $table->integer('ancho_mm'); // en milímetros
            $table->decimal('stock_disponible_metros', 8, 2); // en metros cuadrados
            $table->date('fecha_ingreso');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rollos');
    }
};