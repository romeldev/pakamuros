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
            $table->unsignedBigInteger('IdComorbilidad')->primary();
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->boolean('HipertensionArt')->default(false);
            $table->boolean('Obesidad')->default(false);
            $table->boolean('Dislipidemia')->default(false);
            $table->boolean('Anemia')->default(false);
            $table->boolean('HigadoGraso')->default(false);
            $table->boolean('EnfTiroidea')->default(false);
            $table->boolean('Tuberculosis')->default(false);
            $table->boolean('Tabaquismo')->default(false);
            $table->boolean('Cancer')->default(false);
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
