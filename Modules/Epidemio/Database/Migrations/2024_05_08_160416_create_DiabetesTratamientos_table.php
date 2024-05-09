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
            $table->unsignedBigInteger('IdTratamiento')->primary();
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->boolean('TratamientoNoMed')->default(false);
            $table->boolean('Metforminav')->default(false);
            $table->boolean('Sulfolinurea')->default(false);
            $table->boolean('InhibidoresDPP4')->default(false);
            $table->boolean('InsulinaHuman')->default(false);
            $table->boolean('InsulinaAnalogas')->default(false);
            $table->boolean('Glargina100')->default(false);
            $table->boolean('Glargina300')->default(false);
            $table->boolean('Lyspro')->default(false);
            $table->boolean('Glusilina')->default(false);
            $table->boolean('Aspart')->default(false);
            $table->boolean('Deglude')->default(false);
            $table->boolean('Glitazonas')->default(false);
            $table->boolean('Glifozinas')->default(false);
            $table->boolean('Agonistas')->default(false);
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
