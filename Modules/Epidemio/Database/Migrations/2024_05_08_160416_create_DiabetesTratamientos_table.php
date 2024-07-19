<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesTratamientos', function (Blueprint $table) {
            $table->id('IdTratamiento');
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->boolean('TratamientoNoMed')->default(false);
            $table->boolean('Metformina')->nullable();
            $table->boolean('Sulfolinurea')->nullable();
            $table->boolean('InhibidoresDPP4')->nullable();
            $table->boolean('InsulinaHuman')->nullable();
            $table->boolean('InsulinaAnalogas')->nullable();
            $table->boolean('Glargina100')->nullable();
            $table->boolean('Glargina300')->nullable();
            $table->boolean('Lyspro')->nullable();
            $table->boolean('Glusilina')->nullable();
            $table->boolean('Aspart')->nullable();
            $table->boolean('Deglude')->nullable();
            $table->boolean('Glitazonas')->nullable();
            $table->boolean('Glifozinas')->nullable();
            $table->boolean('Agonistas')->nullable();
            $table->string('OtroTratamiento')->nullable();
            $table->unsignedTinyInteger('TiempoAnios')->default(0);
            $table->unsignedTinyInteger('TiempoMeses')->default(0);
            $table->unsignedTinyInteger('Educacion')->default(1);
            $table->string('IdIndicador',2)->constrained('DiabetesIndicadoresCumplimientos', 'IdIndicador');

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
        Schema::dropIfExists('DiabetesTratamientos');
    }
}
