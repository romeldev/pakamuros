<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEdadGestacionalAtencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->integer('EdadGestacionalSemanas')->nullable()->after('AlturaUterina');
            $table->integer('EdadGestacionalDias')->nullable()->after('EdadGestacionalSemanas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->dropColumn('EdadGestacionalSemanas');
            $table->dropColumn('EdadGestacionalDias');
        });
    }
}
