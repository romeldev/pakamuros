<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\GrupoFocalizadoTableSeeder;

class CreateMGruposFocalizadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_grupos_focalizados', function (Blueprint $table) {
            $table->id('IdGrupoFocalizado');
            $table->string('Descripcion');
        });

        (new GrupoFocalizadoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_grupos_focalizados');
    }
}
