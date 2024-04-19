<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCalificacionesReferenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefCalificacionesReferencia', function (Blueprint $table) {
            $table->id('IdCalificacionReferencia');
            $table->string('Descripcion');
            $table->string('Codigo');
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefCalificacionesReferencia');
    }

    public function seed()
    {
        $data = [
            [ 'IdCalificacionReferencia' => 1, 'Codigo' => 'J', 'Descripcion' => 'JUSTIFICADO' ],
            [ 'IdCalificacionReferencia' => 2, 'Codigo' => 'NJ', 'Descripcion' => 'INJUSTIFICADO' ],
        ];

        DB::unprepared('SET IDENTITY_INSERT RefCalificacionesReferencia ON');
        DB::table('RefCalificacionesReferencia')->insert($data);
        DB::unprepared('SET IDENTITY_INSERT RefCalificacionesReferencia OFF');
    }
}
