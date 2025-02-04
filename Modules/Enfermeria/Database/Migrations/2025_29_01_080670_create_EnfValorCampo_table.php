<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfValorCampoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfValorCampo', function (Blueprint $table) {
            $table->id('IdValorCampo');
            $table->string('Descripcion');
            $table->unsignedBigInteger('IdCampo')->nullable();
            $table->integer('Valor');

            $table->foreign('IdCampo')
            ->references('IdCampo') // Apunta al campo Id de EnfsubEscala
            ->on('EnfCampoSubEscala')
            ->onDelete('set null');
        });

        DB::table('EnfValorCampo')->insert([
            // CAIDAS PREVIAS - ESCALA DOWNTON
            ['IdCampo' => 1, 'Descripcion' => 'SI', 'Valor' => 1],
            ['IdCampo' => 1, 'Descripcion' => 'NO', 'Valor' => 0],

            // USO DE MEDICAMENTOS - ESCALA DOWNTON
            ['IdCampo' => 2, 'Descripcion' => 'NINGUNO', 'Valor' => 0],
            ['IdCampo' => 2, 'Descripcion' => 'TRANQUILIZANTES - SEDANTES', 'Valor' => 1],
            ['IdCampo' => 2, 'Descripcion' => 'DIURÉTICOS', 'Valor' => 1],
            ['IdCampo' => 2, 'Descripcion' => 'HIPOTENSORES (NO DIURÉTICOS)', 'Valor' => 1],
            ['IdCampo' => 2, 'Descripcion' => 'ANTIPARKINSORIANOS', 'Valor' => 1],
            ['IdCampo' => 2, 'Descripcion' => 'ANTIDEPRESIVOS', 'Valor' => 1],
            ['IdCampo' => 2, 'Descripcion' => 'OTROS MEDICAMENTOS', 'Valor' => 1],

            // DÉFICIT SENSORIAL - ESCALA DOWNTON
            ['IdCampo' => 3, 'Descripcion' => 'NINGUNO', 'Valor' => 0],
            ['IdCampo' => 3, 'Descripcion' => 'ALTERACIONES VISUALES', 'Valor' => 1],
            ['IdCampo' => 3, 'Descripcion' => 'ALTERACIONES AUDITIVAS', 'Valor' => 1],
            ['IdCampo' => 3, 'Descripcion' => 'EXTREMIDADES - ICTUS', 'Valor' => 1],

            // ESTADO MENTAL - ESCALA DOWNTON
            ['IdCampo' => 4, 'Descripcion' => 'ORIENTADO', 'Valor' => 0],
            ['IdCampo' => 4, 'Descripcion' => 'CONFUSO', 'Valor' => 1],

            // DEAMBULACION - ESCALA DOWNTON
            ['IdCampo' => 5, 'Descripcion' => 'NORMAL', 'Valor' => 0],
            ['IdCampo' => 5, 'Descripcion' => 'SEGURA CON AYUDA', 'Valor' => 1],
            ['IdCampo' => 5, 'Descripcion' => 'INSEGURA CON AYUDA - SIN AYUDA', 'Valor' => 1],
            ['IdCampo' => 5, 'Descripcion' => 'NO DEAMBULA', 'Valor' => 1],


            // CONDICION FISICA - ESCALA NORTON
            ['IdCampo' => 6, 'Descripcion' => 'BUENA', 'Valor' => 4],
            ['IdCampo' => 6, 'Descripcion' => 'REGULAR', 'Valor' => 3],
            ['IdCampo' => 6, 'Descripcion' => 'POBRE', 'Valor' => 2],
            ['IdCampo' => 6, 'Descripcion' => 'MUY MALA', 'Valor' => 1],

            // ESTADO MENTAL - ESCALA NORTON
            ['IdCampo' => 7, 'Descripcion' => 'ORIENTADO', 'Valor' => 4],
            ['IdCampo' => 7, 'Descripcion' => 'APÁTICO', 'Valor' => 3],
            ['IdCampo' => 7, 'Descripcion' => 'CONFUSO', 'Valor' => 2],
            ['IdCampo' => 7, 'Descripcion' => 'INCONSCIENTE', 'Valor' => 1],

            // ACTIVIDAD - ESCALA NORTON
            ['IdCampo' => 8, 'Descripcion' => 'DEAMBULA', 'Valor' => 4],
            ['IdCampo' => 8, 'Descripcion' => 'DEAMBULA CON AYUDA', 'Valor' => 3],
            ['IdCampo' => 8, 'Descripcion' => 'CAMA - SILLA', 'Valor' => 2],
            ['IdCampo' => 8, 'Descripcion' => 'ENCAMADO', 'Valor' => 1],

            // MOVILIDAD - ESCALA NORTON
            ['IdCampo' => 9, 'Descripcion' => 'TOTAL', 'Valor' => 4],
            ['IdCampo' => 9, 'Descripcion' => 'DISMINUIDA', 'Valor' => 3],
            ['IdCampo' => 9, 'Descripcion' => 'MUY LIMITADA', 'Valor' => 2],
            ['IdCampo' => 9, 'Descripcion' => 'INMÓVIL', 'Valor' => 1],

            // INCONTINENCIA - ESCALA NORTON
            ['IdCampo' => 10, 'Descripcion' => 'CONTROL', 'Valor' => 4],
            ['IdCampo' => 10, 'Descripcion' => 'INCONTINENCIA OCASIONAL', 'Valor' => 3],
            ['IdCampo' => 10, 'Descripcion' => 'URINARIA', 'Valor' => 2],
            ['IdCampo' => 10, 'Descripcion' => 'URINARIA - FECAL', 'Valor' => 1],


            // DIAGNÓSTICO - ESCALA HUMPTY DUMPTY
            ['IdCampo' => 11, 'Descripcion' => 'PROBLEMAS NEUROLÓGICOS', 'Valor' => 4],
            ['IdCampo' => 11, 'Descripcion' => 'ALTERACIONES DE OXIGENACIÓN', 'Valor' => 3],
            ['IdCampo' => 11, 'Descripcion' => 'TRANSTORNO PSÍQUICO O DE CONDUCTA', 'Valor' => 2],
            ['IdCampo' => 11, 'Descripcion' => 'OTRO DIAGNÓSTICO', 'Valor' => 1],

            // DETERIORO COGNITIVO - ESCALA HUMPTY DUMPTY
            ['IdCampo' => 12, 'Descripcion' => 'NO CONOCE SUS LIMITACIONES', 'Valor' => 3],
            ['IdCampo' => 12, 'Descripcion' => 'SE LE OLVIDA SUS LIMITACIONES', 'Valor' => 2],
            ['IdCampo' => 12, 'Descripcion' => 'ORIENTADO EN SUS PROPIAS CAPACIDADES', 'Valor' => 1],

            // FACTORES AMBIENTALES - ESCALA HUMPTY DUMPTY
            ['IdCampo' => 13, 'Descripcion' => 'CAIDAS DE BEBE O NIÑO PEQUEÑO DESDE LA CAMA', 'Valor' => 4],
            ['IdCampo' => 13, 'Descripcion' => 'USA DIPOSITIVOS DE AYUDA EN LA CUNA', 'Valor' => 3],
            ['IdCampo' => 13, 'Descripcion' => 'PACIENTE EN LA CAMA', 'Valor' => 2],
            ['IdCampo' => 13, 'Descripcion' => 'PACIENTE QUE DEAMBULA', 'Valor' => 1],

            // CIRGUGÍA O SEDACIÓN ANESTÉSICA - ESCALA HUMPTY DUMPTY
            ['IdCampo' => 14, 'Descripcion' => 'DENTRO DE 24 HORAS', 'Valor' => 3],
            ['IdCampo' => 14, 'Descripcion' => 'DENTRO DE 48 HORAS', 'Valor' => 2],
            ['IdCampo' => 14, 'Descripcion' => 'MAS DE 48 HORAS - NINGUNA', 'Valor' => 1],

            // MEDICACIÓN - ESCALA HUMPTY DUMPTY
            ['IdCampo' => 15, 'Descripcion' => 'USO DE MÚLTIPLES MEDICAMENTOS, SEDANTES, HIPNÓTICOS, BARBITÚRICOS, FENOTIAZINAS, ANTIDEPRESIVOS, LAXANTES, DIURÉTICOS, NARCÓTICOS', 'Valor' => 3],
            ['IdCampo' => 15, 'Descripcion' => 'UNO DE LOS MEDICAMENTOS ANTES MENCIONADOS', 'Valor' => 2],
            ['IdCampo' => 15, 'Descripcion' => 'NINGUNO', 'Valor' => 1],


            // MOVILIDAD - ESCALA BRADEN Q
            ['IdCampo' => 16, 'Descripcion' => 'COMPLETAMENTE INMÓVIL', 'Valor' => 1],
            ['IdCampo' => 16, 'Descripcion' => 'MUY LIMITADO', 'Valor' => 2],
            ['IdCampo' => 16, 'Descripcion' => 'LIGERAMENTE LIMITADO', 'Valor' => 3],
            ['IdCampo' => 16, 'Descripcion' => 'SIN LIMITACIONES', 'Valor' => 4],

            // ACTIVIDAD - ESCALA BRADEN Q
            ['IdCampo' => 17, 'Descripcion' => 'ENCAMADO', 'Valor' => 1],
            ['IdCampo' => 17, 'Descripcion' => 'SENTADO', 'Valor' => 2],
            ['IdCampo' => 17, 'Descripcion' => 'CAMINA OCASIONALMENTE', 'Valor' => 3],
            ['IdCampo' => 17, 'Descripcion' => 'CAMINA CON FRECUENCIA', 'Valor' => 4],

            // PERCEPCIÓN SENSORIAL - ESCALA BRADEN Q
            ['IdCampo' => 18, 'Descripcion' => 'COMPLETAMENTE LIMITADA', 'Valor' => 1],
            ['IdCampo' => 18, 'Descripcion' => 'MUY LIMITADA', 'Valor' => 2],
            ['IdCampo' => 18, 'Descripcion' => 'LIGERAMENTE LIMITADA', 'Valor' => 3],
            ['IdCampo' => 18, 'Descripcion' => 'SIN LIMITACIONES', 'Valor' => 4],

            // HUMEDAD - ESCALA BRADEN Q
            ['IdCampo' => 19, 'Descripcion' => 'CONSTANTEMENTE HÚMEDO', 'Valor' => 1],
            ['IdCampo' => 19, 'Descripcion' => 'FRECUENTEMENTE HÚMEDO', 'Valor' => 2],
            ['IdCampo' => 19, 'Descripcion' => 'OCASIONALMENTE HÚMEDO', 'Valor' => 3],
            ['IdCampo' => 19, 'Descripcion' => 'CASI NUNCA', 'Valor' => 4],

            // FRICCIÓN Y CIZALLAMIENTO - ESCALA BRADEN Q
            ['IdCampo' => 20, 'Descripcion' => 'PROBABLEMENTE IMPORTANTE', 'Valor' => 1],
            ['IdCampo' => 20, 'Descripcion' => 'PROBLEMÁTICA', 'Valor' => 2],
            ['IdCampo' => 20, 'Descripcion' => 'PROBLEMA POTENCIAL', 'Valor' => 3],
            ['IdCampo' => 20, 'Descripcion' => 'SIN PROBLEMAS', 'Valor' => 4],

            // NUTRICIÓN - ESCALA BRADEN Q
            ['IdCampo' => 21, 'Descripcion' => 'MUY POBRE', 'Valor' => 1],
            ['IdCampo' => 21, 'Descripcion' => 'INADECUADA', 'Valor' => 2],
            ['IdCampo' => 21, 'Descripcion' => 'ADECUADA', 'Valor' => 3],
            ['IdCampo' => 21, 'Descripcion' => 'EXCELENTE', 'Valor' => 4],

            // PERFUSIÓN - ESCALA BRADEN Q
            ['IdCampo' => 22, 'Descripcion' => 'EXTREMADAMENTE COMPROMETIDA', 'Valor' => 1],
            ['IdCampo' => 22, 'Descripcion' => 'COMPROMETIDA', 'Valor' => 2],
            ['IdCampo' => 22, 'Descripcion' => 'ADECUADA', 'Valor' => 3],
            ['IdCampo' => 22, 'Descripcion' => 'EXCELENTE', 'Valor' => 4],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfValorCampo');
    }
}
