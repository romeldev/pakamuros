<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDescripcionPrelecturaToAnatoSubProcesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoSubprocesos', function (Blueprint $table) {
            $table->string('DescripcionPrelectura')->nullable(); // Ajusta la columna después de 'Nombre' si es necesario
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoSubprocesos');
    }
}
