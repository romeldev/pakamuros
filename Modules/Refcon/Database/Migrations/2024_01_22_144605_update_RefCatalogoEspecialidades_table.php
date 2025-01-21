<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRefCatalogoEspecialidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Eliminar columna no usada IdEspecialidadRefcon
        Schema::table('CatalogoEspecialidades', function (Blueprint $table) {
            if( Schema::hasColumn('CatalogoEspecialidades', 'IdEspecialidadRefcon') ){
                $table->dropColumn('IdEspecialidadRefcon');    
            }
        });

        Schema::table('CatalogoEspecialidades', function (Blueprint $table) {
            if( !Schema::hasColumn('CatalogoEspecialidades', 'CodigoProfesionRefcon') ){
                $table->string('CodigoProfesionRefcon', 2)->nullable();      
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('CatalogoEspecialidades', function (Blueprint $table) {
            if( Schema::hasColumn('CatalogoEspecialidades', 'CodigoProfesionRefcon') ){
                $table->dropColumn('CodigoProfesionRefcon');    
            }
        });
    }
}
