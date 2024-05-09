<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesSeguimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdSeguimiento')->primary();
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedMediumInteger('Edad');
            $table->unsignedTinyInteger('IdGradoInstruccion');
            $table->unsignedTinyInteger('Asegurado');
            $table->unsignedSmallInteger('IdTipoSeguro')->nullable();
            $table->string('OtroSeguro')->nullable();
            $table->date('FechaCaptacion');
            $table->string('IdTipoCaso', 2)->constrained('DiabetesTiposCasos', 'IdTipoCaso');
            $table->unsignedTinyInteger('TiempoEnfAnios')->default(0);
            $table->unsignedTinyInteger('TiempoEnfMeses')->default(0);
            $table->string('IdTipoDiabetes',2 )->constrained('DiabetesTipos', 'IdTipoDiabetes');
            $table->string('OtroTipoDiabetes')->nullable();
            $table->unsignedDouble('Peso');
            $table->unsignedDouble('Talla');
            $table->unsignedDouble('IMC');
            $table->unsignedDouble('PerimetroCintura')->nullable();
            $table->string('Presion');
            $table->unsignedTinyInteger('NroConsultas')->default(0);
            $table->unsignedTinyInteger('NroHospi')->default(0);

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
        Schema::dropIfExists('DiabetesSeguimientos');
    }
}
