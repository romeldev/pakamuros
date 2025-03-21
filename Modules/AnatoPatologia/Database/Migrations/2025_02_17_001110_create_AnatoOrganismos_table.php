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
            ['Descripcion' => 'Candida SPP'],//1
            ['Descripcion' => 'Herpes Virus'],//2
            ['Descripcion' => 'Trichomona Vaginalis'],//3
            ['Descripcion' => 'Cambios en la flora sugestivos de vaginosis bacteriana'],//4
            ['Descripcion' => 'Actinomyces SPP'],//5
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoOrganismos');
    }
}
