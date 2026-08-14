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
    Schema::table('pedidos', function (Blueprint $table) {
    $table->foreignId('articulo_id')->nullable()->constrained('articulos')->onDelete('set null');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('pedidos', function (Blueprint $table) {
    $table->dropForeign(['articulo_id']);
    $table->dropColumn('articulo_id');
});
    }
};
