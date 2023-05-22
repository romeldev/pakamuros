<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NocResultadoTableSeeder;

class CreateEnfNocResultadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_noc_resultados', function (Blueprint $table) {
            $table->id('IdResultado');
            $table->foreignId('IdClase')->constrained('enf_noc_clases', 'IdClase');
            $table->text('Codigo');
            $table->string('Nombre');
        });

        (new NocResultadoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_noc_resultados');
    }
}
