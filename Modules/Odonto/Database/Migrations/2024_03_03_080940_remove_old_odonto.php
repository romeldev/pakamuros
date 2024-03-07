<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RemoveOldOdonto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::dropIfExists('ce_odonto_medicamento_tratamiento');
        Schema::dropIfExists('ce_odont_condicion_diente');
        Schema::dropIfExists('ce_odont_factcattratamientos');
        Schema::dropIfExists('ce_odont_diagnosticos');
        Schema::dropIfExists('ce_odont_tratamientos');
        Schema::dropIfExists('ce_odont_condiciones');
        Schema::dropIfExists('ce_odonto_evaluacion_tratamiento');
        Schema::dropIfExists('ce_odont_evaluaciones');
        Schema::dropIfExists('ce_odont_indices_higiene_oral_simpl');
        Schema::dropIfExists('ce_odont_riesgos_caries');
        Schema::dropIfExists('ce_odont_niveles_riesgo_caries');
        Schema::dropIfExists('ce_odont_niveles_exp_caries');
        Schema::dropIfExists('ce_odont_niveles_estado_higiene');
        Schema::dropIfExists('ce_odont_niveles_cons_azucar');
        Schema::dropIfExists('ce_odont_plantilla_indice_higiene_oral_simpl');
        Schema::dropIfExists('ce_odont_diente_seccion');
        Schema::dropIfExists('ce_odonto_tipos_tratamientos');
        Schema::dropIfExists('ce_odont_dientes');
        Schema::dropIfExists('ce_odont_tipos_secciones_dentales');
        Schema::dropIfExists('ce_odontogramas');
        Schema::dropIfExists('ce_odont_tipos_raiz');
        Schema::dropIfExists('ce_odont_tipos_oclusales');
        Schema::dropIfExists('ce_etapas_vida');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
