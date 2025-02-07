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
            $table->decimal('Valor', 10, 2);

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

            // ------------------------ NUEVOS DATOS -------------------------
            // ACTIVIDAD MOTORA - ALDRETE
            ['IdCampo' => 23, 'Descripcion' => 'MUEVE 4 EXTREMIDADES', 'Valor' => 2],
            ['IdCampo' => 23, 'Descripcion' => 'MUEVE 2 EXTREMIDADES', 'Valor' => 1],
            ['IdCampo' => 23, 'Descripcion' => 'NO MUEVE LAS EXTREMIDADES', 'Valor' => 0],

            // RESPIRACIÓN - ALDRETE
            ['IdCampo' => 24, 'Descripcion' => 'RESPIRA PROFUNDAMENTE Y TOSE FRECUENTEMENTE', 'Valor' => 2],
            ['IdCampo' => 24, 'Descripcion' => 'DISNEA O RESPIRACIÓN LIMITADA', 'Valor' => 1],
            ['IdCampo' => 24, 'Descripcion' => 'APNEA O EN VENTILACIÓN MECÁNICA', 'Valor' => 0],

            // CIRCULACIÓN - ALDRETE
            ['IdCampo' => 25, 'Descripcion' => 'PERSIÓN ARTERIAL <20%', 'Valor' => 2],
            ['IdCampo' => 25, 'Descripcion' => 'PRESIÓN ARTERIAL 20% - 40%', 'Valor' => 1],
            ['IdCampo' => 25, 'Descripcion' => 'PRESIÓN ARTERIAL >40%', 'Valor' => 0],

            // CONCIENCIA - ALDRETE
            ['IdCampo' => 26, 'Descripcion' => 'COMPLETAMENTE DESPIERTO', 'Valor' => 2],
            ['IdCampo' => 26, 'Descripcion' => 'RESPONDE AL LLAMADO', 'Valor' => 1],
            ['IdCampo' => 26, 'Descripcion' => 'NO RESPONDE AL LLAMADO', 'Valor' => 0],

            // SATURACIÓN DE OXÍGENO - ALDRETE
            ['IdCampo' => 27, 'Descripcion' => 'MANTIENE UNA SAO2 >92%', 'Valor' => 2],
            ['IdCampo' => 27, 'Descripcion' => 'NECESITA O2 PARA SU SAO2 >90%', 'Valor' => 1],
            ['IdCampo' => 27, 'Descripcion' => 'SAO2 < 90%', 'Valor' => 0],


            // EXPRESIÓN FACIAL - ESCALA BPS
            ['IdCampo' => 28, 'Descripcion' => 'RELAJADA', 'Valor' => 1],
            ['IdCampo' => 28, 'Descripcion' => 'PARCIALMENTE TENSA', 'Valor' => 2],
            ['IdCampo' => 28, 'Descripcion' => 'TOTALMENTE TENSA', 'Valor' => 3],
            ['IdCampo' => 28, 'Descripcion' => 'HACIENDO MUECA', 'Valor' => 4],

            // MOVIMIENTO DE LOS MIEMBROS SUPERIORES - ESCALA BPS
            ['IdCampo' => 29, 'Descripcion' => 'RELAJADOS', 'Valor' => 1],
            ['IdCampo' => 29, 'Descripcion' => 'PARCIALMENTE FLEXIONADOS', 'Valor' => 2],
            ['IdCampo' => 29, 'Descripcion' => 'TOTALMENTE FLEXIONADOS', 'Valor' => 3],
            ['IdCampo' => 29, 'Descripcion' => 'TOTALMENTE CONTRAIDOS', 'Valor' => 4],

            // VENTILACIÓN MECANICA - ESCALA BPS
            ['IdCampo' => 30, 'Descripcion' => 'TOLERANDO MOVIMIENTOS', 'Valor' => 1],
            ['IdCampo' => 30, 'Descripcion' => 'TOSIENDO, PERO TOLERANDO LA MAYOR PARTE DE TIEMPO', 'Valor' => 2],
            ['IdCampo' => 30, 'Descripcion' => 'LUCHANDO CONTRA VENTILADOR', 'Valor' => 3],
            ['IdCampo' => 30, 'Descripcion' => 'IMPOSIBILIDAD DE CONTROLAR EL VENTILADOR', 'Valor' => 4],


            // OCULAR - GLASGOW
            ['IdCampo' => 31, 'Descripcion' => 'ESPONTÁNEA', 'Valor' => 4],
            ['IdCampo' => 31, 'Descripcion' => 'ESTÍMULO VERBAL ', 'Valor' => 3],
            ['IdCampo' => 31, 'Descripcion' => 'AL DOLOR', 'Valor' => 2],
            ['IdCampo' => 31, 'Descripcion' => 'NO HAY APERTURA OCULAR', 'Valor' => 1],

            // VERBAL - GLASGOW
            ['IdCampo' => 32, 'Descripcion' => 'ORIENTADA, CONVERSA', 'Valor' => 5],
            ['IdCampo' => 32, 'Descripcion' => 'DESORIENTADA, CONFUSA', 'Valor' => 4],
            ['IdCampo' => 32, 'Descripcion' => 'PALABRAS INAPROPIADAS', 'Valor' => 3],
            ['IdCampo' => 32, 'Descripcion' => 'SONIDOS INCOMPRENSIBLES', 'Valor' => 2],
            ['IdCampo' => 32, 'Descripcion' => 'NO HAY RESPUESTA VERBAL', 'Valor' => 1],

            // MOTORA - GLASGOW
            ['IdCampo' => 33, 'Descripcion' => 'OBEDECE ÓRDENES', 'Valor' => 6],
            ['IdCampo' => 33, 'Descripcion' => 'LOCALIZA DOLOR', 'Valor' => 5],
            ['IdCampo' => 33, 'Descripcion' => 'FLEXIÓN NORMAL (RETIRA)', 'Valor' => 4],
            ['IdCampo' => 33, 'Descripcion' => 'FLEXIÓN ANORMAL (DESORIENTACIÓN)', 'Valor' => 3],
            ['IdCampo' => 33, 'Descripcion' => 'EXTENSIÓN (DESCEREBRACIÓN)', 'Valor' => 2],
            ['IdCampo' => 33, 'Descripcion' => 'NO HAY RESPUESTA MOTORA', 'Valor' => 1],


            // ESTADO DE CONCIENCIA - STEWARD
            ['IdCampo' => 34, 'Descripcion' => 'DESPIERTA, LLORA', 'Valor' => 2],
            ['IdCampo' => 34, 'Descripcion' => 'RESPONDE A ESTÍMULOS', 'Valor' => 1],
            ['IdCampo' => 34, 'Descripcion' => 'NO RESPONDE', 'Valor' => 0],

            // SISTEMA RESPIRATORIO - STEWARD
            ['IdCampo' => 35, 'Descripcion' => 'RESPIRA, TOSE', 'Valor' => 2],
            ['IdCampo' => 35, 'Descripcion' => 'RESPIRACIÓN SUPERFICIAL', 'Valor' => 1],
            ['IdCampo' => 35, 'Descripcion' => 'APNEA', 'Valor' => 0],

            // ACTIVIDAD MUSCULAR - STEWARD
            ['IdCampo' => 36, 'Descripcion' => 'MUVE 4 EXTREMIDADES SIN AGOTARSE', 'Valor' => 2],
            ['IdCampo' => 36, 'Descripcion' => 'MUEVE 2 EXTREMIDADES', 'Valor' => 1],
            ['IdCampo' => 36, 'Descripcion' => 'NO MUEVE NINGUNA EXTREMIDAD', 'Valor' => 0],


            // FRECUENCIA CARDIACA - APGAR
            ['IdCampo' => 37, 'Descripcion' => '> 100', 'Valor' => 2],
            ['IdCampo' => 37, 'Descripcion' => '< 100', 'Valor' => 1],
            ['IdCampo' => 37, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // ESFUERZO RESPIRATORIO - APGAR
            ['IdCampo' => 38, 'Descripcion' => 'LLANTO VIGOROSO', 'Valor' => 2],
            ['IdCampo' => 38, 'Descripcion' => 'DÉBIL, IRREGULAR', 'Valor' => 1],
            ['IdCampo' => 38, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // TONO MUSCULAR - APGAR
            ['IdCampo' => 39, 'Descripcion' => 'MOVIMINETOS ACTIVOS', 'Valor' => 2],
            ['IdCampo' => 39, 'Descripcion' => 'EXTREMIDADES ALGO FLEXIONADAS', 'Valor' => 1],
            ['IdCampo' => 39, 'Descripcion' => 'FLÁCIDO', 'Valor' => 0],

            // RESPUESTA A ESTÍMULOS - APGAR
            ['IdCampo' => 40, 'Descripcion' => 'LLANTO', 'Valor' => 2],
            ['IdCampo' => 40, 'Descripcion' => 'MUECAS', 'Valor' => 1],
            ['IdCampo' => 40, 'Descripcion' => 'SIN RESPUESTA', 'Valor' => 0],

            // COLOR - APGAR
            ['IdCampo' => 41, 'Descripcion' => 'ROSADO', 'Valor' => 2],
            ['IdCampo' => 41, 'Descripcion' => 'ACROSIANOSIS, TRONCO ROSADO', 'Valor' => 1],
            ['IdCampo' => 41, 'Descripcion' => 'CIANOSIS O PALIDEZ GENERALIZADA', 'Valor' => 0],


            // QUEJIDO RESPIRATORIO - SILVERMAN
            ['IdCampo' => 42, 'Descripcion' => 'AUDIBLE SIN ESTETOSCOPIO', 'Valor' => 2],
            ['IdCampo' => 42, 'Descripcion' => 'AUDIBLE CON ESTETOSCOPIO', 'Valor' => 1],
            ['IdCampo' => 42, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // ALETEO NASAL - SILVERMAN
            ['IdCampo' => 43, 'Descripcion' => 'MARCADO', 'Valor' => 2],
            ['IdCampo' => 43, 'Descripcion' => 'MÍNIMO', 'Valor' => 1],
            ['IdCampo' => 43, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // TIRAJE INTERCOSTAL - SILVERMAN
            ['IdCampo' => 44, 'Descripcion' => 'MARCADO', 'Valor' => 2],
            ['IdCampo' => 44, 'Descripcion' => 'APENAS VISIBLE', 'Valor' => 1],
            ['IdCampo' => 44, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // RETRACCIÓN ESTERNAL - SILVERMAN
            ['IdCampo' => 45, 'Descripcion' => 'MARCADO', 'Valor' => 2],
            ['IdCampo' => 45, 'Descripcion' => 'APENAS VISIBLE', 'Valor' => 1],
            ['IdCampo' => 45, 'Descripcion' => 'AUSENTE', 'Valor' => 0],

            // DISOCIACIÓN TORÁCICO-ABDOMINAL - SILVERMAN
            ['IdCampo' => 46, 'Descripcion' => 'DISCORDANCIA', 'Valor' => 2],
            ['IdCampo' => 46, 'Descripcion' => 'HUNDIMIENTO DEL TÓRAX Y EL ABDOMEN', 'Valor' => 1],
            ['IdCampo' => 46, 'Descripcion' => 'SINCRONIZADO', 'Valor' => 0],


            // FORMA DE LA OREJA - CAPURRO
            ['IdCampo' => 47, 'Descripcion' => 'PABELLÓN TOTALMENTE INCURVADO', 'Valor' => 24],
            ['IdCampo' => 47, 'Descripcion' => 'PABELLÓN INCURVADO EN TODO EL BORDE SUPERIOR', 'Valor' => 16],
            ['IdCampo' => 47, 'Descripcion' => 'PABELLÓN PARCIALMENTE INCURVADO EN EL BORDE SUPERIOR', 'Valor' => 8],
            ['IdCampo' => 47, 'Descripcion' => 'CHATA, DEFORME, PABELLÓN NO INCURVADO', 'Valor' => 0],

            // TAMAÑO DE LA GLÁNDULA MAMARIA - CAPURRO
            ['IdCampo' => 48, 'Descripcion' => 'PALPABLE: MAYOR DE 10mm', 'Valor' => 15],
            ['IdCampo' => 48, 'Descripcion' => 'PALPABLE: ENTRE 5 Y 10mm', 'Valor' => 10],
            ['IdCampo' => 48, 'Descripcion' => 'PALPABLE: MENOR DE 5mm', 'Valor' => 5],
            ['IdCampo' => 48, 'Descripcion' => 'NO PALPABLE', 'Valor' => 0],

            // FORMACIÓN DEL PEZÓN - CAPURRO
            ['IdCampo' => 49, 'Descripcion' => 'AREOLA PUNTEADA, BORDE LEVANTADO: DIÁMETRO > 7.5mm', 'Valor' => 15],
            ['IdCampo' => 49, 'Descripcion' => 'AREOLA PUNTEADA, BORDE NO ELEVADO: DIÁMETRO > 7.5mm', 'Valor' => 10],
            ['IdCampo' => 49, 'Descripcion' => 'AREOLA LISA Y CHATA: DIÁMETRO < 7.5mm', 'Valor' => 5],
            ['IdCampo' => 49, 'Descripcion' => 'SIN AREOLA, APENAS VISIBLE', 'Valor' => 0],

            // TEXTURA DE PIEL - CAPURRO
            ['IdCampo' => 50, 'Descripcion' => 'GRUESA, GRIETAS PROFUNDAS APERGAMINADAS', 'Valor' => 20],
            ['IdCampo' => 50, 'Descripcion' => 'GRUESA, GRIETAS SUPERFICIALES, DESCAMACIÓN EN MANOS Y PIES', 'Valor' => 15],
            ['IdCampo' => 50, 'Descripcion' => 'MAS GRUESA, DESCAMACIÓN SUPERFICIAL DISCRETA', 'Valor' => 10],
            ['IdCampo' => 50, 'Descripcion' => 'FINA, LISA', 'Valor' => 5],
            ['IdCampo' => 50, 'Descripcion' => 'MUY FINA, GELATINOSA', 'Valor' => 0],

            // PLIEGUES PLANTARES - CAPURRO
            ['IdCampo' => 51, 'Descripcion' => 'SURCOS EN MÁS DE LA 1/2 ANTERIOR', 'Valor' => 20],
            ['IdCampo' => 51, 'Descripcion' => 'SURCOS EN LA 1/2 ANTERIOR', 'Valor' => 15],
            ['IdCampo' => 51, 'Descripcion' => 'MARCAS BIEN DEFINIDAS EN LA 1/2 ANTERIOR, SURCOS EN LA 1/2 ANTERIOR', 'Valor' => 10],
            ['IdCampo' => 51, 'Descripcion' => 'MARCAS MAL DEFINIDAS EN LA 1/2 ANTERIOR', 'Valor' => 5],
            ['IdCampo' => 51, 'Descripcion' => 'SIN PLIEGUES', 'Valor' => 0],


            // CAPACIDAD DE CUIDADO - ECOG
            ['IdCampo' => 52, 'Descripcion' => 'ACTIVIDAD NORMAL, SIN RESTRICIÓN NI AYUDA', 'Valor' => 0],
            ['IdCampo' => 52, 'Descripcion' => 'ACTIVIDAD RESTRINGUIDA, DEAMBULA', 'Valor' => 1],
            ['IdCampo' => 52, 'Descripcion' => 'INCAPACIDAD PARA CUALQUIER ACTIVIDAD LABORAL. MENOS DEL 50% DEL TIEMPO ENCAMADO', 'Valor' => 2],
            ['IdCampo' => 52, 'Descripcion' => 'CAPACIDAD RESTRINGIDA PARA LOS CUIDADOS Y EL ASEO PERSONAL. MAS DEL 50% DEL TIEMPO ENCAMADO', 'Valor' => 3],
            ['IdCampo' => 52, 'Descripcion' => 'INCAPACIDAD TOTAL. NO PUEDE CUIDAR DE SI MISMO, EL 100% DEL TIEMPO ENCAMADO', 'Valor' => 4],
            ['IdCampo' => 52, 'Descripcion' => 'DIFUNTO', 'Valor' => 5],

            // MOTRICIDAD - BRAMAGE
            ['IdCampo' => 53, 'Descripcion' => 'I. NO PARÁLISIS', 'Valor' => 1],
            ['IdCampo' => 53, 'Descripcion' => 'II. INCAPACIDAD PARA LEVANTAR LOS MIEMBROS INFERIORES EN EXTENSIÓN', 'Valor' => 2],
            ['IdCampo' => 53, 'Descripcion' => 'III. INCAPACIDAD PARA FLEXIONAR LA RODILLA', 'Valor' => 3],
            ['IdCampo' => 53, 'Descripcion' => 'IV. INCAPACIDAD PARA FLEXIONAR EL TOBILLO', 'Valor' => 4],

            // RESPUESTA A ESTÍMULOS - RAMSAY
            ['IdCampo' => 54, 'Descripcion' => 'ANSIOSO Y/O AGITADO', 'Valor' => 1],
            ['IdCampo' => 54, 'Descripcion' => 'COOPERADOR, ORIENTADOR Y TRANQUILO', 'Valor' => 2],
            ['IdCampo' => 54, 'Descripcion' => 'RESPONDER A LLAMADA', 'Valor' => 3],
            ['IdCampo' => 54, 'Descripcion' => 'DORMIDO, CON RÁPIDA RESPUESTA A LA LUZ O SONIDO', 'Valor' => 4],
            ['IdCampo' => 54, 'Descripcion' => 'RESPUESTA LENTA A LA LUZ O SONIDO', 'Valor' => 5],
            ['IdCampo' => 54, 'Descripcion' => 'NO HAY RESPUESTA', 'Valor' => 6],

            // NIVEL DE SEDACIÓN Y AGITACIÓN - RICHMOND
            ['IdCampo' => 55, 'Descripcion' => 'COMBATIVO: ANSIOSO VIOLENTO', 'Valor' => 4],
            ['IdCampo' => 55, 'Descripcion' => 'MUY AGITADO: INTENTA RETIRARSE LOS CATÉTERES, TET, ETC', 'Valor' => 3],
            ['IdCampo' => 55, 'Descripcion' => 'AGITADO: MOVIMIENTOS MUY FRECUENTES, LUCHA CON EL RESPIRADOR', 'Valor' => 2],
            ['IdCampo' => 55, 'Descripcion' => 'ANSIOSO: INQUIETO, PERO SIN CONDUCTA VIOLENTA NI MOVIMIENTOS EXCESIVOS', 'Valor' => 1],
            ['IdCampo' => 55, 'Descripcion' => 'ALERTA Y TRANQUILO', 'Valor' => 0],
            ['IdCampo' => 55, 'Descripcion' => 'ADORMILADO: DESPIERTA CON LA VOZ, MANTIENE OJOS ABIERTOS MÁS DE 10 SEGUNDOS', 'Valor' => -1],
            ['IdCampo' => 55, 'Descripcion' => 'SEDACIÓN LIGERA: DESPIERTA CON LA VOZ, NO MANTIENE OJOS ABIERTOS MÁS DE 10 SEGUNDOS', 'Valor' => -2],
            ['IdCampo' => 55, 'Descripcion' => 'SEDACIÓN MODERADA: SE MUEVE Y ABRE LOS OJOS A LA ORDEN, NO DIRIGE LA MIRADA', 'Valor' => -3],
            ['IdCampo' => 55, 'Descripcion' => 'SEDACIÓN PROFUNDA: NO RESPONDE, ABRE LOS OJOS A LA ESTIMULACIÓN FÍSICA', 'Valor' => -4],
            ['IdCampo' => 55, 'Descripcion' => 'SEDACIÓN MUY PROFUNDA: NO HAY RESPUESTA A LA ESTIMULACIÓN FÍSICA', 'Valor' => -5],

            // NIVEL DE DOLOR - EVA
            ['IdCampo' => 56, 'Descripcion' => '[0] SIN DOLOR', 'Valor' => 0],
            ['IdCampo' => 56, 'Descripcion' => '[1] SIN DOLOR', 'Valor' => 1],
            ['IdCampo' => 56, 'Descripcion' => '[2] POCO DOLOR', 'Valor' => 2],
            ['IdCampo' => 56, 'Descripcion' => '[3] POCO DOLOR', 'Valor' => 3],
            ['IdCampo' => 56, 'Descripcion' => '[4] DOLOR MODERADO', 'Valor' => 4],
            ['IdCampo' => 56, 'Descripcion' => '[5] DOLOR MODERADO', 'Valor' => 5],
            ['IdCampo' => 56, 'Descripcion' => '[6] DOLOR FUERTE', 'Valor' => 6],
            ['IdCampo' => 56, 'Descripcion' => '[7] DOLOR FUERTE', 'Valor' => 7],
            ['IdCampo' => 56, 'Descripcion' => '[8] DOLOR MUY FUERTE', 'Valor' => 8],
            ['IdCampo' => 56, 'Descripcion' => '[9] DOLOR MUY FUERTE', 'Valor' => 9],
            ['IdCampo' => 56, 'Descripcion' => '[10] DOLOR EXTREMO', 'Valor' => 10],

            // ESTADO DE ZONA DE PUNCIÓN - MADDOX
            ['IdCampo' => 57, 'Descripcion' => 'SIN DOLOR, ERITEMA, HINCHAZON, NI CORDON PALPABLE', 'Valor' => 0],
            ['IdCampo' => 57, 'Descripcion' => 'POCO DOLOR, SIN ERITEMA, HINCHAZÓN, NI CORDON PALPABLE', 'Valor' => 1],
            ['IdCampo' => 57, 'Descripcion' => 'CON DOLOR, CON ERITEMA Y/O HINCHAZÓN, SIN CORDÓN', 'Valor' => 2],
            ['IdCampo' => 57, 'Descripcion' => 'CON DOLOR, CON ERITEMA, HINCHAZON, ENDURECIMIENTO O CORDÓN VENOSO PALPABLE > 6cm POR ENCIMA DEL SITIO DE INSERCIÓN', 'Valor' => 3],
            ['IdCampo' => 57, 'Descripcion' => 'SENSIBLE, CON ERITEMA, HINCHAZÓN, ENDURECIMIENTO, CORDÓN VENOSO PALPABLE > 6cm POR ENCIMA DEL SITIO DE INSERCION Y/O PURULENCIA', 'Valor' => 4],
            ['IdCampo' => 57, 'Descripcion' => 'TROMBOSIS VENOSA FRANCA CON TODOS LOS SIGNOS ANTERIORES Y DIFICULTAD O DETENCIÓN DE LA PREFUSIÓN', 'Valor' => 5],


            // CONCIENCIA - LPP
            ['IdCampo' => 58, 'Descripcion' => 'CONSCIENTE', 'Valor' => 1],
            ['IdCampo' => 58, 'Descripcion' => 'COLABORADOR', 'Valor' => 2],
            ['IdCampo' => 58, 'Descripcion' => 'REACTIVO', 'Valor' => 3],
            ['IdCampo' => 58, 'Descripcion' => 'AREACTIVO', 'Valor' => 4],

            // HEMODINÁMICA - LPP
            ['IdCampo' => 59, 'Descripcion' => 'SIN APORTE', 'Valor' => 1],
            ['IdCampo' => 59, 'Descripcion' => 'CON EXPANSIÓN', 'Valor' => 2],
            ['IdCampo' => 59, 'Descripcion' => 'CON DOPAMINA O DOBUTAMINA', 'Valor' => 3],
            ['IdCampo' => 59, 'Descripcion' => 'CON ADRENALINA O NORADRENALINA', 'Valor' => 4],

            // RESPIRATORIO - LPP
            ['IdCampo' => 60, 'Descripcion' => 'CON BAJA NECESIDAD DE OXÍGENO', 'Valor' => 1],
            ['IdCampo' => 60, 'Descripcion' => 'CON ALTA NECESIDAD DE OXÍGENO', 'Valor' => 2],
            ['IdCampo' => 60, 'Descripcion' => 'CON SOPORTE RESPIRATORIO', 'Valor' => 3],
            ['IdCampo' => 60, 'Descripcion' => 'CON VENTILACIÓN MECÁNICA', 'Valor' => 4],

            // MOVILIDAD - LPP
            ['IdCampo' => 61, 'Descripcion' => 'INDEPENDIENTE', 'Valor' => 1],
            ['IdCampo' => 61, 'Descripcion' => 'DEPENDIENTE, PERO MÓVIL', 'Valor' => 2],
            ['IdCampo' => 61, 'Descripcion' => 'ESCASA MOVILIDAD', 'Valor' => 3],
            ['IdCampo' => 61, 'Descripcion' => 'INMÓVIL', 'Valor' => 4],

            // TEMPERATURA - LPP
            ['IdCampo' => 62, 'Descripcion' => '37° O MENOS', 'Valor' => 0],
            ['IdCampo' => 62, 'Descripcion' => '38° O MÁS', 'Valor' => 1],

            // SATURACIÓN - LPP
            ['IdCampo' => 63, 'Descripcion' => 'O2 >= 90%', 'Valor' => 0],
            ['IdCampo' => 63, 'Descripcion' => 'O2 < 90%', 'Valor' => 1],

            // PA SISTÓLICA - LPP
            ['IdCampo' => 64, 'Descripcion' => '>= 100mmHg', 'Valor' => 0],
            ['IdCampo' => 64, 'Descripcion' => '< 100 mmHg', 'Valor' => 1],

            // ESTADO DE PIEL - LPP
            ['IdCampo' => 65, 'Descripcion' => 'BUENO - POR VER', 'Valor' => 0],
            ['IdCampo' => 65, 'Descripcion' => 'MALO - POR VER', 'Valor' => 1],

            // PACIENTE PRONO - LPP
            ['IdCampo' => 66, 'Descripcion' => 'SI - POR VER', 'Valor' => 0],
            ['IdCampo' => 66, 'Descripcion' => 'NO - POR VER', 'Valor' => 1],

            // TIEMPO DE PERMANENCIA EN UCI/UCIN - LPP
            ['IdCampo' => 67, 'Descripcion' => '1 SEMANA', 'Valor' => 0.5],
            ['IdCampo' => 67, 'Descripcion' => '2 SEMANAS', 'Valor' => 1],
            ['IdCampo' => 67, 'Descripcion' => '3 SEMANAS', 'Valor' => 1.5],
            ['IdCampo' => 67, 'Descripcion' => '4 SEMANAS', 'Valor' => 2],
            ['IdCampo' => 67, 'Descripcion' => '5 SEMANAS', 'Valor' => 2.5],
            ['IdCampo' => 67, 'Descripcion' => '6 SEMANAS', 'Valor' => 3],
            ['IdCampo' => 67, 'Descripcion' => '7 SEMANAS', 'Valor' => 3.5],
            ['IdCampo' => 67, 'Descripcion' => '8 SEMANAS', 'Valor' => 4],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfValorCampo');
    }
}
