<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Primero, convertir los datos existentes de metros a mm
        // Asumiendo que los valores actuales están en metros
        DB::table('pedidos')->update([
            'ancho_solicitado' => DB::raw('ancho_solicitado * 1000')
        ]);

        // Luego cambiar el tipo de columna a integer
        Schema::table('pedidos', function (Blueprint $table) {
            $table->integer('ancho_solicitado')->change();
        });
    }

    public function down()
    {
        // Revertir: convertir de mm a metros y cambiar a decimal
        DB::table('pedidos')->update([
            'ancho_solicitado' => DB::raw('ancho_solicitado / 1000')
        ]);

        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('ancho_solicitado', 8, 2)->change();
        });
    }
};