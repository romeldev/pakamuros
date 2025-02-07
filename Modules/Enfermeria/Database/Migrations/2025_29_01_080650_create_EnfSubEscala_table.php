<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfSubEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfSubEscala', function (Blueprint $table) {
            $table->id('IdSubescala');
            $table->string('Descripcion');
            $table->unsignedBigInteger('IdEscala')->nullable();
            $table->foreign('IdEscala')
            ->references('Id') // Apunta al campo Id de EnfEscala
            ->on('EnfEscala')
            ->onDelete('set null');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfSubEscala')->insert([
            ['Descripcion' => 'Escala de J. H. Downton', 'IdEscala' => 1], //1
            ['Descripcion' => 'Escala de Norton', 'IdEscala' => 1], //2
            ['Descripcion' => 'Escala de Humpty Dumpty', 'IdEscala' => 1], //3
            ['Descripcion' => 'Escala de Braden Q', 'IdEscala' => 1], //4

            ['Descripcion' => 'Escala de Aldrete', 'IdEscala' => 2], //5
            ['Descripcion' => 'Escala de BPS (BEHAVIORAL PAIN SCORE)', 'IdEscala' => 3], //6
            ['Descripcion' => 'Escala de Coma de Glasgow', 'IdEscala' => 4], //7

            ['Descripcion' => 'Escala de Steward', 'IdEscala' => 5], //8
            ['Descripcion' => 'Test de Apgar', 'IdEscala' => 6], //9
            ['Descripcion' => 'Test de Silverman', 'IdEscala' => 7], //10

            ['Descripcion' => 'Test de Capurro (Edad Gestacional)', 'IdEscala' => 8], //11

            ['Descripcion' => 'Escala de ECOG', 'IdEscala' => 9], //12
            ['Descripcion' => 'Escala de Bromage', 'IdEscala' => 10], //13
            ['Descripcion' => 'Escala de Ramsay', 'IdEscala' => 11], //14
            ['Descripcion' => 'Escala de Richmond', 'IdEscala' => 12], //15

            ['Descripcion' => 'Escala Análoga Visual (EVA)', 'IdEscala' => 13], //16
            ['Descripcion' => 'Escala de Maddox (Flebitis)', 'IdEscala' => 14], //17
            ['Descripcion' => 'Escala de RLPP en UCI', 'IdEscala' => 15], //18

            ['Descripcion' => 'Escala TISS-28', 'IdEscala' => 16], //19

        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfSubEscala');
    }
}
