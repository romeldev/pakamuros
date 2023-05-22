<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Database\Seeders\NandaDiagnosticoTableSeeder;

class CreateEnfNandaDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_nanda_diagnosticos', function (Blueprint $table) {
            $table->id('IdDiagnostico');
            $table->foreignId('IdClase')->constrained('enf_nanda_clases', 'IdClase');
            $table->string('Codigo')->nullable();
            $table->text('Nombre')->nullable();
        });
        (new NandaDiagnosticoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_nanda_diagnosticos');
    }
}
