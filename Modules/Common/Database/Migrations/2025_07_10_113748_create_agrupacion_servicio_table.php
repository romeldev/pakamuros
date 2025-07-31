<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgrupacionServicioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('AgrupacionServicio', function (Blueprint $table) {
            $table->id('IdAgrupacion'); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('Abreviatura', 50); 
            $table->string('Nombre', 150); 
            $table->timestamps(); 
        });


        // Insertar datos iniciales
        DB::table('AgrupacionServicio')->insert([
            ['Abreviatura' => 'CE', 'Nombre' => 'CONSULTA EXTERNA'],
            ['Abreviatura' => 'ATUE', 'Nombre' => 'ATENCIÓN DE URGENCIAS Y EMERGENCIAS'],
            ['Abreviatura' => 'EMG', 'Nombre' => 'EMERGENCIA'],
            ['Abreviatura' => 'ATG', 'Nombre' => 'ATENCIÓN DE LA GESTANTE EN PERIODO DE PARTO'],
            ['Abreviatura' => 'ATORN', 'Nombre' => 'ATENCIÓN EN EL ÁREA DE OBSERVACIÓN DEL RECIÉN NACIDO'],
            ['Abreviatura' => 'COB', 'Nombre' => 'CENTRO OBSTÉTRICO'],
            ['Abreviatura' => 'CQX', 'Nombre' => 'CENTRO QUIRÚRGICO'],
            ['Abreviatura' => 'ATOPO', 'Nombre' => 'ATENCIÓN EN ÁREA DE OBSERVACIÓN DE PACIENTE POST OPERADO (CIRUGÍA AMBULATORIA)'],
            ['Abreviatura' => 'INT', 'Nombre' => 'INTERNAMIENTO'],
            ['Abreviatura' => 'HOSP', 'Nombre' => 'HOSPITALIZACIÓN'],
            ['Abreviatura' => 'CI', 'Nombre' => 'CUIDADOS INTENSIVOS'],
            ['Abreviatura' => 'AP', 'Nombre' => 'ANATOMÍA PATOLÓGICA'],
            ['Abreviatura' => 'PAT', 'Nombre' => 'PATOLOGÍA CLÍNICA'],
            ['Abreviatura' => 'PR', 'Nombre' => 'PRUEBAS RÁPIDAS Y TOMA DE MUESTRA'],
            ['Abreviatura' => 'DIX', 'Nombre' => 'DIAGNÓSTICO POR IMÁGENES'],
            ['Abreviatura' => 'MR', 'Nombre' => 'MEDICINA DE REHABILITACIÓN'],
            ['Abreviatura' => 'NUT', 'Nombre' => 'NUTRICIÓN Y DIETÉTICA'],
            ['Abreviatura' => 'ATMED', 'Nombre' => 'ATENCIÓN CON MEDICAMENTOS'],
            ['Abreviatura' => 'FAR', 'Nombre' => 'FARMACIA'],
            ['Abreviatura' => 'DIA', 'Nombre' => 'DIÁLISIS'],
            ['Abreviatura' => 'RAD', 'Nombre' => 'RADIOTERAPIA'],
            ['Abreviatura' => 'MEDN', 'Nombre' => 'MEDICINA NUCLEAR'],
            ['Abreviatura' => 'QUIM', 'Nombre' => 'QUIMIOTERAPIA'],
            ['Abreviatura' => 'MHIP', 'Nombre' => 'MEDICINA HIPERBÁRICA'],
            ['Abreviatura' => 'LIMP', 'Nombre' => 'LIMPIEZA, DESINFECCIÓN Y ESTERILIZACIÓN'],
            ['Abreviatura' => 'CEST', 'Nombre' => 'CENTRAL DE ESTERILIZACIÓN'],
            ['Abreviatura' => 'TAP', 'Nombre' => 'TRASPORTE ASISTIDO DE PACIENTES'],
            ['Abreviatura' => 'RECON', 'Nombre' => 'REFERENCIA Y CONTRAREFERENCIA'],
            ['Abreviatura' => 'REGAT', 'Nombre' => 'REGISTROS DE ATENCIÓN EN SALUD E INFORMACIÓN'],
            ['Abreviatura' => 'SFAM', 'Nombre' => 'SALUD FAMILIAR Y COMUNITARIA'],
            ['Abreviatura' => 'SP', 'Nombre' => 'SALUD PÚBLICA'],
            ['Abreviatura' => 'ADM', 'Nombre' => 'ADMINISTRATIVAS'],
            ['Abreviatura' => 'BS', 'Nombre' => 'BANCO DE SANGRE'],
            ['Abreviatura' => 'ATASI', 'Nombre' => 'ACTIVIDADES DE TRABAJO ASISTENCIA!. DE SALUD INDIVIDUAL'],
            ['Abreviatura' => 'ASTSP', 'Nombre' => 'ACTIVIDADES ASISTENCIALES DE TRABAJO DE SALUD PÚBLICA'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('AgrupacionServicio');
    }
}
