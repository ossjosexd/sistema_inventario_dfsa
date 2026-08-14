<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('movimiento_inventario', function (Blueprint $table) {
            if (!Schema::hasColumn('movimiento_inventario', 'cliente_id')) {
                $table->foreignId('cliente_id')
                      ->nullable()
                      ->constrained('clientes')
                      ->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('movimiento_inventario', function (Blueprint $table) {
            $table->dropForeign(['cliente_id']);
            $table->dropColumn('cliente_id');
        });
    }
};