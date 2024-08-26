<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIndexToRecetaCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->index('FechaReceta', 'IX_RecetaCabecera_FechaReceta');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropIndex('IX_RecetaCabecera_FechaReceta');
        });
    }
}
