<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCalificacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefCalificaciones', function (Blueprint $table) {
            $table->string('Codigo', 2);
            $table->string('Descripcion');

            $table->primary('Codigo');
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

        Schema::dropIfExists('RefCalificaciones');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefCalificaciones ON');
        DB::table('RefCalificaciones')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefCalificaciones OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => 'J', 'Descripcion' => 'JUSTIFICADO' ],
            [ 'Codigo' => 'NJ', 'Descripcion' => 'INJUSTIFICADO' ],
        ];
    }
}
