<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Cambiar a decimal con 3 decimales (suficiente para metros)
            $table->decimal('ancho_solicitado', 8, 3)->change();
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Revertir a float o al tipo anterior (ej. decimal(8,2))
            $table->decimal('ancho_solicitado', 8, 2)->change();
        });
    }
};