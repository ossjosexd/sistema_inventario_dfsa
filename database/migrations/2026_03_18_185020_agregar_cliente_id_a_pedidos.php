<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Eliminar el campo cliente (string) si existe
            if (Schema::hasColumn('pedidos', 'cliente')) {
                $table->dropColumn('cliente');
            }
            // Agregar cliente_id como foreign key
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropForeign(['cliente_id']);
            $table->dropColumn('cliente_id');
            $table->string('cliente')->nullable(); // restaurar si es necesario
        });
    }
};