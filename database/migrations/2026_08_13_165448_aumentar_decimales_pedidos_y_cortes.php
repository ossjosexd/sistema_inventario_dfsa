<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pedidos', function ($table) {
            $table->decimal('ancho_solicitado', 10, 4)->change();
        });

        Schema::table('cortes_optimizados', function ($table) {
            $table->decimal('ancho_corte', 10, 4)->change();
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
