<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rollos', function (Blueprint $table) {
            // Eliminar el campo tipo_material
            $table->dropColumn('tipo_material');
            // Agregar articulo_id como clave foránea
            $table->foreignId('articulo_id')->nullable()->constrained('articulos')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('rollos', function (Blueprint $table) {
            $table->dropForeign(['articulo_id']);
            $table->dropColumn('articulo_id');
            $table->string('tipo_material');
        });
    }
};