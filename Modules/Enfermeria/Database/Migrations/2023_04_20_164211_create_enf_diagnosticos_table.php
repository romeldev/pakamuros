<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\DiagnosticoTableSeeder;

class CreateEnfDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_diagnosticos', function (Blueprint $table) {
            $table->id('IdDiagnostico');
            $table->string('Nombre');
        });

        (new DiagnosticoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_diagnosticos');
    }
}
