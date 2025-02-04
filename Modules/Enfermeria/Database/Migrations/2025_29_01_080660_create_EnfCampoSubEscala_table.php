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
            ['Descripcion' => 'CAIDAS PREVIAS', 'Idsubescala' => 1],
            ['Descripcion' => 'USO DE MEDICAMENTOS', 'Idsubescala' => 1],
            ['Descripcion' => 'DÉFICIT SENSORIAL', 'Idsubescala' => 1],
            ['Descripcion' => 'ESTADO MENTAL', 'Idsubescala' => 1],
            ['Descripcion' => 'DEAMBULACIÓN', 'Idsubescala' => 1],

            // CAMPOS PARA NORTON
            ['Descripcion' => 'CONDICIÓN FÍSICA', 'Idsubescala' => 2],
            ['Descripcion' => 'ESTADO MENTAL', 'Idsubescala' => 2],
            ['Descripcion' => 'ACTIVIDAD', 'Idsubescala' => 2],
            ['Descripcion' => 'MOVILIDAD', 'Idsubescala' => 2],
            ['Descripcion' => 'INCONTINENCIA', 'Idsubescala' => 2],

            // CAMPOS PARA HUMPTY DUMPTY
            ['Descripcion' => 'DIAGNÓSTICO', 'Idsubescala' => 3],
            ['Descripcion' => 'DETERIORO COGNITIVO', 'Idsubescala' => 3],
            ['Descripcion' => 'FACTORES AMBIENTALES', 'Idsubescala' => 3],
            ['Descripcion' => 'CIRUGÍA O SEDACIÓN ANESTÉSICA', 'Idsubescala' => 3],
            ['Descripcion' => 'MEDICACIÓN', 'Idsubescala' => 3],

            // CAMPOS PARA BRADEN Q
            ['Descripcion' => 'MOVILIDAD', 'Idsubescala' => 4],
            ['Descripcion' => 'ACTIVIDAD', 'Idsubescala' => 4],
            ['Descripcion' => 'PERCEPSIÓN SENSORIAL', 'Idsubescala' => 4],
            ['Descripcion' => 'HUMEDAD', 'Idsubescala' => 4],
            ['Descripcion' => 'FRICCIÓN Y CIZALLAMIENTO', 'Idsubescala' => 4],
            ['Descripcion' => 'NUTRICIÓN', 'Idsubescala' => 4],
            ['Descripcion' => 'PERFUSIÓN', 'Idsubescala' => 4],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfCampoSubEscala');
    }
}
