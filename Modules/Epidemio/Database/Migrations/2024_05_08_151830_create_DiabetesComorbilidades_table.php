<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesComorbilidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesComorbilidades', function (Blueprint $table) {
            $table->id('IdComorbilidad');
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->boolean('HipertensionArt')->nullable();
            $table->boolean('Obesidad')->nullable();
            $table->boolean('Dislipidemia')->nullable();
            $table->boolean('Anemia')->nullable();
            $table->boolean('HigadoGraso')->nullable();
            $table->boolean('EnfTiroidea')->nullable();
            $table->boolean('Tuberculosis')->nullable();
            $table->boolean('Tabaquismo')->nullable();
            $table->boolean('Cancer')->nullable();
            $table->string('OtroCancer')->nullable();
            $table->boolean('Otros')->default(false);
            $table->string('OtraComorbilidad')->nullable();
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
        Schema::dropIfExists('DiabetesComorbilidades');
    }
}
