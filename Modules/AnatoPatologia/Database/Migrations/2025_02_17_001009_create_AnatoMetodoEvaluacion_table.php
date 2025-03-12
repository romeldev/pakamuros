<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoMetodoEvaluacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoMetodoEvaluacion', function (Blueprint $table) {
            $table->id('IdAnatoMetodoEvaluacion');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoMetodoEvaluacion')->insert([
            ['Descripcion' => 'Citología Convencional'],//1
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoMetodoEvaluacion');
    }
}
