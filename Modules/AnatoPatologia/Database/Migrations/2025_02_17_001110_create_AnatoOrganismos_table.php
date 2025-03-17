<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoOrganismosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoOrganismos', function (Blueprint $table) {
            $table->id('IdAnatoOrganismos');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoOrganismos')->insert([
            ['Descripcion' => 'Ninguno'],//1
            ['Descripcion' => 'Candida SPP'],//2
            ['Descripcion' => 'Herpes Virus'],//3
            ['Descripcion' => 'Trichomona Vaginalis'],//4
            ['Descripcion' => 'Cambios en la flora sugestivos de vaginosis bacteriana'],//5
            ['Descripcion' => 'Actinomyces SPP'],//6
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoOrganismos');
    }
}
