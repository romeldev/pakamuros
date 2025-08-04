<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddParametroAdmisionConsultaAutomaticaAsegurado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Parametro::createByKey('ADMISION.CONSULTA_AUTOMATICA_ASEGURADO', '1', 'Consulta automatica del asegurado en la IAFAS en el proceso de Admisión');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::deleteByKey('ADMISION.CONSULTA_AUTOMATICA_ASEGURADO');
    }
}
