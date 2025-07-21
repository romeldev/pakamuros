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
    {   if (!Schema::hasTable('EnfSubEscala')) {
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
            ['Descripcion' => 'Escala de Norton', 'IdEscala' => 2], //2
            ['Descripcion' => 'Escala de Humpty Dumpty', 'IdEscala' => 1], //3
            ['Descripcion' => 'Escala de Braden Q', 'IdEscala' => 2], //4

            ['Descripcion' => 'Escala de Aldrete', 'IdEscala' => 3], //5
            ['Descripcion' => 'Escala de BPS (BEHAVIORAL PAIN SCORE)', 'IdEscala' => 4], //6
            ['Descripcion' => 'Escala de Coma de Glasgow', 'IdEscala' => 5], //7

            ['Descripcion' => 'Escala de Steward', 'IdEscala' => 6], //8
            ['Descripcion' => 'Test de Apgar', 'IdEscala' => 7], //9
            ['Descripcion' => 'Test de Silverman', 'IdEscala' => 8], //10

            ['Descripcion' => 'Test de Capurro (Edad Gestacional)', 'IdEscala' => 9], //11 HASTA ACAÁ ESTRÁN LOS PDF Y VISTA

            ['Descripcion' => 'Escala de ECOG', 'IdEscala' => 10], //12
            ['Descripcion' => 'Escala de Bromage', 'IdEscala' => 11], //13
            ['Descripcion' => 'Escala de Ramsay', 'IdEscala' => 12], //14
            ['Descripcion' => 'Escala de Richmond', 'IdEscala' => 13], //15

            ['Descripcion' => 'Escala Análoga Visual (EVA)', 'IdEscala' => 14], //16
            ['Descripcion' => 'Escala de Maddox (Flebitis)', 'IdEscala' => 15], //17
            ['Descripcion' => 'Escala de RLPP en UCI', 'IdEscala' => 16], //18
            ['Descripcion' => 'Escala de Dolor (PIPP)', 'IdEscala' => 17], //19

            ['Descripcion' => 'Escala TISS-28', 'IdEscala' => 18], //20

        ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('EnfSubEscala');
    }
}
