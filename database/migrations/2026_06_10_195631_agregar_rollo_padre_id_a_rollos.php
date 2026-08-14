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
        Schema::table('rollos', function (Blueprint $table) {
            $table->foreignId('rollo_padre_id')->nullable()->constrained('rollos')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('rollos', function (Blueprint $table) {
            $table->dropForeign(['rollo_padre_id']);
            $table->dropColumn('rollo_padre_id');
        });
    }
};
