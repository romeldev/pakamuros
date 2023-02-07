<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlergiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alergias', function (Blueprint $table) {
            $table->id('IdAlergia');
            $table->foreignId('IdPaciente');
            $table->text('Descripcion');
            $table->string('Respuesta');
        });

        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'TieneAlergias') ){
                $table->boolean('TieneAlergias')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alergias');

        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->dropColumn('TieneAlergias');
        });
    }
}
