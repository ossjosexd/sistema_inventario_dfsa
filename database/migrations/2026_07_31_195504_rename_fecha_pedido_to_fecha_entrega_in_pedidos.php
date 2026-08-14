// database/migrations/YYYY_MM_DD_xxxxxx_rename_fecha_pedido_to_fecha_entrega_in_pedidos.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->renameColumn('fecha_pedido', 'fecha_entrega');
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->renameColumn('fecha_entrega', 'fecha_pedido');
        });
    }
};
