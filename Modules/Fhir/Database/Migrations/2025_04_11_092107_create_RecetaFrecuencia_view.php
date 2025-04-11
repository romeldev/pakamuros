<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecetaFrecuenciaView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement('CREATE VIEW VRecetaFrecuencia AS SELECT * FROM SISJAEN..receta_frecuencias');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (DB::connection('sigh')->select("SELECT OBJECT_ID('VRecetaFrecuencia', 'V') AS ViewExists")[0]->ViewExists) {
            DB::connection('sigh')->statement('DROP VIEW VRecetaFrecuencia');
        }
    }
}
