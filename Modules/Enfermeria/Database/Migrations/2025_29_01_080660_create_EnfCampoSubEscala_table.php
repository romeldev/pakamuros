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
    {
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
            ['Descripcion' => 'TIEMPO DE PERMANENCIA EN UCI/UCIN', 'Idsubescala' => 18], //67

            // // CAMPOS PARA TISS-28
            // ['Descripcion' => 'ACTIVIDADES BÁSICAS', 'Idsubescala' => 19], //68
            // ['Descripcion' => 'APOYO VENTILATORIO', 'Idsubescala' => 19], //69
            // ['Descripcion' => 'APOYO CARDIOVASCULAR', 'Idsubescala' => 19], //70
            // ['Descripcion' => 'APOYO RENAL', 'Idsubescala' => 19], //71
            // ['Descripcion' => 'APOYO NEUROLÓGICO', 'Idsubescala' => 19], //72
            // ['Descripcion' => 'APOYO METABÓLICO', 'Idsubescala' => 19], //73
            // ['Descripcion' => 'INTERVENCONES ESPECÍFICAS', 'Idsubescala' => 19], //74
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfCampoSubEscala');
    }
}
