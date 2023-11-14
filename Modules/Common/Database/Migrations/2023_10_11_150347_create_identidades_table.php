<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIdentidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('identidades', function (Blueprint $table) {
            $table->id();

            $table->string('CodError')->nullable();
            $table->string('NroDocumento')->nullable();
            $table->string('DigitoVericarioin')->nullable();
            $table->string('apellido_paterno')->nullable();
            $table->string('apellido_materno')->nullable();
            $table->string('apellido_casada')->nullable();
            $table->string('nombres')->nullable();
            $table->string('cod_ubi_cont_domi')->nullable();
            $table->string('cod_ubi_pais_domi')->nullable();
            $table->string('cod_ubi_depa_domi')->nullable();
            $table->string('cod_ubi_prov_domi')->nullable();
            $table->string('cod_ubi_dist_domi')->nullable();
            $table->string('cont_domi')->nullable();
            $table->string('pais_domi')->nullable();
            $table->string('depa_domi')->nullable();
            $table->string('prov_domi')->nullable();
            $table->string('dist_domi')->nullable();
            $table->string('estado_civil')->nullable();
            $table->string('sexo')->nullable();
            $table->string('cod_ubi_cont_naci')->nullable();
            $table->string('cod_ubi_pais_naci')->nullable();
            $table->string('cod_ubi_depa_naci')->nullable();
            $table->string('cod_ubi_prov_naci')->nullable();
            $table->string('cod_ubi_dist_naci')->nullable();
            $table->string('cont_naci')->nullable();
            $table->string('pais_naci')->nullable();
            $table->string('depa_naci')->nullable();
            $table->string('prov_naci')->nullable();
            $table->string('dist_naci')->nullable();
            $table->string('fecha_naci')->nullable();
            $table->string('nombre_padre')->nullable();
            $table->string('nombre_madre')->nullable();
            $table->string('fecha_inscripcion')->nullable();
            $table->string('fecha_expedicion')->nullable();
            $table->string('restriccion')->nullable();
            $table->string('prefijo_direccion')->nullable();
            $table->string('direccion')->nullable();
            $table->string('numero_direccion')->nullable();
            $table->string('block_chalet')->nullable();
            $table->string('interior')->nullable();
            $table->string('urbanizacion')->nullable();
            $table->string('etapa')->nullable();
            $table->string('manzana')->nullable();
            $table->string('lote')->nullable();
            $table->string('prefijo_block_chalet')->nullable();
            $table->string('prefijo_dep_piso_interior')->nullable();
            $table->string('prefijo_urb_cond_resid')->nullable();
            $table->string('reservado')->nullable();
            $table->string('imagen')->nullable();
            $table->string('firma')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('identidades');
    }
}
