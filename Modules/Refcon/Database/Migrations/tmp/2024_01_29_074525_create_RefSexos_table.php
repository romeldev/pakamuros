<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSexosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('RefSexos', function (Blueprint $table) {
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
        Schema::dropIfExists('RefSexos');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefSexos ON');
        DB::table('RefSexos')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefSexos OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => 'M', 'Descripcion' => 'MASCULINO' ],
            [ 'Codigo' => 'F', 'Descripcion' => 'FEMENINO' ],
        ];
    }
}
