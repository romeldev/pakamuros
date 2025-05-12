<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddCamposToAnatoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoSolicitudes', function (Blueprint $table) {
            $table->integer('IdDiagnostico')->nullable(); // Ajusta la columna después de 'Nombre' si es necesario
            $table->integer('Cantidad')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoSolicitudes');
    }
}
