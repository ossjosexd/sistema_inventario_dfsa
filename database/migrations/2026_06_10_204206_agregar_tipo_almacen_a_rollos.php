<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rollos', function (Blueprint $table) {
            $table->enum('tipo_almacen', ['original', 'retazo'])->default('original')->after('codigo');
        });
    }

    public function down()
    {
        Schema::table('rollos', function (Blueprint $table) {
            $table->dropColumn('tipo_almacen');
        });
    }
};