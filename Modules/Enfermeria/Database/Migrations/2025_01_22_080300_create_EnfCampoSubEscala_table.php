<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfCampoSubEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   if (!Schema::hasTable('EnfCampoSubEscala')) {
        Schema::create('EnfCampoSubEscala', function (Blueprint $table) {
            $table->id('IdCampo');
            $table->string('Descripcion');
            $table->unsignedBigInteger('Idsubescala')->nullable();

            $table->foreign('Idsubescala')
            ->references('Idsubescala') // Apunta al campo Id de EnfsubEscala
            ->on('EnfSubEscala')
            ->onDelete('set null');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfCampoSubEscala')->insert([
            // CAMPOS PARA DOWNTON
            ['Descripcion' => 'CAIDAS PREVIAS', 'Idsubescala' => 1], //1
            ['Descripcion' => 'USO DE MEDICAMENTOS', 'Idsubescala' => 1], //2
            ['Descripcion' => 'DÉFICIT SENSORIAL', 'Idsubescala' => 1], //3
            ['Descripcion' => 'ESTADO MENTAL', 'Idsubescala' => 1], //4
            ['Descripcion' => 'DEAMBULACIÓN', 'Idsubescala' => 1], //5

            // CAMPOS PARA NORTON
            ['Descripcion' => 'CONDICIÓN FÍSICA', 'Idsubescala' => 2], //6
            ['Descripcion' => 'ESTADO MENTAL', 'Idsubescala' => 2], //7
            ['Descripcion' => 'ACTIVIDAD', 'Idsubescala' => 2], //8
            ['Descripcion' => 'MOVILIDAD', 'Idsubescala' => 2], //9
            ['Descripcion' => 'INCONTINENCIA', 'Idsubescala' => 2], //10

            // CAMPOS PARA HUMPTY DUMPTY
            ['Descripcion' => 'DIAGNÓSTICO', 'Idsubescala' => 3], //11
            ['Descripcion' => 'DETERIORO COGNITIVO', 'Idsubescala' => 3], //12
            ['Descripcion' => 'FACTORES AMBIENTALES', 'Idsubescala' => 3], //13
            ['Descripcion' => 'CIRUGÍA O SEDACIÓN ANESTÉSICA', 'Idsubescala' => 3], //14
            ['Descripcion' => 'MEDICACIÓN', 'Idsubescala' => 3], //15

            // CAMPOS PARA BRADEN Q
            ['Descripcion' => 'MOVILIDAD', 'Idsubescala' => 4], //16
            ['Descripcion' => 'ACTIVIDAD', 'Idsubescala' => 4], //17
            ['Descripcion' => 'PERCEPSIÓN SENSORIAL', 'Idsubescala' => 4], //18
            ['Descripcion' => 'HUMEDAD', 'Idsubescala' => 4], //19
            ['Descripcion' => 'FRICCIÓN Y CIZALLAMIENTO', 'Idsubescala' => 4], //20
            ['Descripcion' => 'NUTRICIÓN', 'Idsubescala' => 4], //21
            ['Descripcion' => 'PERFUSIÓN', 'Idsubescala' => 4], //22


            // CAMPOS PARA ALDRETE
            ['Descripcion' => 'ACTIVIDAD MOTORA', 'Idsubescala' => 5], //23
            ['Descripcion' => 'RESPIRACIÓN', 'Idsubescala' => 5], //24
            ['Descripcion' => 'CIRCULACIÓN', 'Idsubescala' => 5], //25
            ['Descripcion' => 'CONCIENCIA', 'Idsubescala' => 5], //26
            ['Descripcion' => 'SATURACIÓN DE OXÍGENO', 'Idsubescala' => 5], //27

            // CAMPOS PARA BPS
            ['Descripcion' => 'EXPRESIÓN FACIAL', 'Idsubescala' => 6], //28
            ['Descripcion' => 'MOVIMIENTO DE LOS MIEMBROS SUPERIORES', 'Idsubescala' => 6], //29
            ['Descripcion' => 'VENTILACIÓN MECANICA', 'Idsubescala' => 6], //30

            // CAMPOS PARA COMA DE GLASGOW
            ['Descripcion' => 'OCULAR', 'Idsubescala' => 7], //31
            ['Descripcion' => 'VERBAL', 'Idsubescala' => 7], //32
            ['Descripcion' => 'MOTORA', 'Idsubescala' => 7], //33


            // CAMPOS PARA STEWARD
            ['Descripcion' => 'ESTADO DE CONCIENCIA', 'Idsubescala' => 8], //34
            ['Descripcion' => 'SISTEMA RESPIRATORIO', 'Idsubescala' => 8], //35
            ['Descripcion' => 'ACTIVIDAD MUSCULAR', 'Idsubescala' => 8], //36

            // CAMPOS PARA APGAR
            ['Descripcion' => 'FRECUENCIA CARDIACA', 'Idsubescala' => 9], //37
            ['Descripcion' => 'ESFUERZO RESPIRATORIO', 'Idsubescala' => 9], //38
            ['Descripcion' => 'TONO MUSCULAR', 'Idsubescala' => 9], //39
            ['Descripcion' => 'RESPUESTA A ESTÍMULOS', 'Idsubescala' => 9], //40
            ['Descripcion' => 'COLOR', 'Idsubescala' => 9], //41

            // CAMPOS PARA SILVERMAN
            ['Descripcion' => 'QUEJIDO RESPIRATORIO', 'Idsubescala' => 10], //42
            ['Descripcion' => 'ALETEO NASAL', 'Idsubescala' => 10], //43
            ['Descripcion' => 'TIRAJE INTERCOSTAL', 'Idsubescala' => 10], //44
            ['Descripcion' => 'RETRACCIÓN ESTERNAL', 'Idsubescala' => 10], //45
            ['Descripcion' => 'DISOCIACIÓN TORÁCICO-ABDOMINAL', 'Idsubescala' => 10], //46


            // CAMPOS PARA CAPURRO
            ['Descripcion' => 'FORMA DE LA OREJA', 'Idsubescala' => 11], //47
            ['Descripcion' => 'TAMAÑO DE LA GLÁNDULA MAMARIA', 'Idsubescala' => 11], //48
            ['Descripcion' => 'FORMACIÓN DEL PEZÓN', 'Idsubescala' => 11], //49
            ['Descripcion' => 'TEXTURA DE PIEL', 'Idsubescala' => 11], //50
            ['Descripcion' => 'PLIEGUES PLANTARES', 'Idsubescala' => 11], //51

            // CAMPOS PARA ECOG
            ['Descripcion' => 'CAPACIDAD DE CUIDADO', 'Idsubescala' => 12], //52

            // CAMPOS PARA BROMAGE
            ['Descripcion' => 'MOTRICIDAD', 'Idsubescala' => 13], //53

            // CAMPOS PARA RAMSAY
            ['Descripcion' => 'RESPUESTA A ESTÍMULOS', 'Idsubescala' => 14], //54

            // CAMPOS PARA RICHMOND
            ['Descripcion' => 'NIVEL DE SEDACIÓN Y AGITACIÓN', 'Idsubescala' => 15], //55

            // CAMPOS PARA EVA
            ['Descripcion' => 'NIVEL DE DOLOR', 'Idsubescala' => 16], //56

            // CAMPOS PARA MADDOX
            ['Descripcion' => 'ESTADO DE ZONA DE PUNSIÓN', 'Idsubescala' => 17], //57

            // CAMPOS PARA LPP EN UCI
            ['Descripcion' => 'CONCIENCIA', 'Idsubescala' => 18], //58
            ['Descripcion' => 'HEMODINÁMICA', 'Idsubescala' => 18], //59
            ['Descripcion' => 'RESPIRATORIO', 'Idsubescala' => 18], //60
            ['Descripcion' => 'MOVILIDAD', 'Idsubescala' => 18], //61
            ['Descripcion' => 'TEMPERATURA', 'Idsubescala' => 18], //62
            ['Descripcion' => 'SATURACIÓN', 'Idsubescala' => 18], //63
            ['Descripcion' => 'P.A. SISTÓLICA', 'Idsubescala' => 18], //64
            ['Descripcion' => 'ESTADO DE PIEL', 'Idsubescala' => 18], //65
            ['Descripcion' => 'PACIENTE PRONO', 'Idsubescala' => 18], //66
            ['Descripcion' => 'TIEMPO DE PERMANENCIA EN UCI/UCIN POR SEMANA', 'Idsubescala' => 18], //67

            // CAMPOS PARA PIPP
            ['Descripcion' => 'GESTACIÓN', 'Idsubescala' => 19], //68
            ['Descripcion' => 'COMPORTAMIENTO (15s)', 'Idsubescala' => 19], //69
            ['Descripcion' => 'AUMENTO DE FRECUENCIA CARDIACA (30s)', 'Idsubescala' => 19], //70
            ['Descripcion' => 'DISMINUCIÓN DE SATURACION O2 (30s)', 'Idsubescala' => 19], //71
            ['Descripcion' => 'ENTRECEJO FRUNCIDO (30s)', 'Idsubescala' => 19], //72
            ['Descripcion' => 'OJO APRETADOS (30s)', 'Idsubescala' => 19], //73
            ['Descripcion' => 'SURCO NASOLABIAL (30s)', 'Idsubescala' => 19], //74


            // CAMPOS PARA TISS-28
            ['Descripcion' => 'Vigilancia Estándar - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //75
            ['Descripcion' => 'Laboratorio - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //76
            ['Descripcion' => 'Medicación - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //77
            ['Descripcion' => 'Cambios Rutinarios de Ropa - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //78
            ['Descripcion' => 'Cambios Frecuentes de Ropa - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //79
            ['Descripcion' => 'Cuidado de Drenaje - ACTIVIDADES BÁSICAS', 'Idsubescala' => 20], //80

            ['Descripcion' => 'Ventilación Mecánica - APOYO VENTILATORIO', 'Idsubescala' => 20], //81
            ['Descripcion' => 'Cuidado de vía - APOYO VENTILATORIO', 'Idsubescala' => 20], //82
            ['Descripcion' => 'Tratamiento - APOYO VENTILATORIO', 'Idsubescala' => 20], //83

            ['Descripcion' => 'Vasoactivo - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //84
            ['Descripcion' => 'Reemplazo Intravenoso - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //85
            ['Descripcion' => 'Catéter Arterial - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //86
            ['Descripcion' => 'Vigilancia de Aurícula Izquierda - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //87
            ['Descripcion' => 'Catéter Venoso - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //88
            ['Descripcion' => 'Reanimación Cardiopulmonar - APOYO CARDIOVASCULAR', 'Idsubescala' => 20], //89

            ['Descripcion' => 'Técnicas - APOYO RENAL', 'Idsubescala' => 20], //90
            ['Descripcion' => 'Medicación - APOYO RENAL', 'Idsubescala' => 20], //91
            ['Descripcion' => 'Diuresis Activa - APOYO RENAL', 'Idsubescala' => 20], //92

            ['Descripcion' => 'APOYO NEUROLÓGICO', 'Idsubescala' => 20], //93

            ['Descripcion' => 'Tratamiento - APOYO METABÓLICO', 'Idsubescala' => 20], //94
            ['Descripcion' => 'Nutrición Parenteral - APOYO METABÓLICO', 'Idsubescala' => 20], //95
            ['Descripcion' => 'Nutrición Enteral - APOYO METABÓLICO', 'Idsubescala' => 20], //96

            ['Descripcion' => 'En UCI - INTERVENCONES ESPECÍFICAS', 'Idsubescala' => 20], //97
            ['Descripcion' => 'Fuera de UCI - INTERVENCONES ESPECÍFICAS', 'Idsubescala' => 20], //98
        ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('EnfCampoSubEscala');
    }
}
