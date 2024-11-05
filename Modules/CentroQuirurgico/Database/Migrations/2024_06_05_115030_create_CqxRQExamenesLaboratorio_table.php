<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQExamenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQExamenesLaboratorio', function (Blueprint $table) {
            $table->id('IdExamenLab');
            $table->foreignId('IdSeguimiento')->constrained('CqxRQSeguimientos','IdSeguimiento');
            $table->string('Hemoglobina')->nullable();
            $table->string('Hematocrito')->nullable();
            $table->string('Plaquetas')->nullable();
            $table->string('GrupoSanguineo')->nullable();
            $table->string('FactorRH')->nullable();
            $table->string('TiempoProtrombina')->nullable();
            $table->string('TiempoTromboplastina')->nullable();
            $table->string('INR')->nullable();
            $table->string('Glucosa')->nullable();
            $table->string('Urea')->nullable();
            $table->string('Creatinina')->nullable();
            $table->string('Sodio')->nullable();
            $table->string('Potasio')->nullable();
            $table->string('Cloro')->nullable();
            $table->string('VIH')->nullable();
            $table->string('HepatitisB')->nullable();
            $table->string('Sifilis')->nullable();
            $table->longText('Otros')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRQExamenesLaboratorio');
    }
}
