<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePruebasViewInPruebas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
          DB::statement('create view VPruebas as 
          select clave_p as IdPrueba,EsPlantilla, Descripcion, count(*) as NPruebas
          from SISJAEN..Pruebas
          where clave_p is not null 
          group by clave_p,EsPlantilla, Descripcion') ;
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW VPruebas');
    }
}
