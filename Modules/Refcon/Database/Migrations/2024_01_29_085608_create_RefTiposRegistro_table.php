<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposRegistroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposRegistro', function (Blueprint $table) {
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
        Schema::dropIfExists('RefTiposRegistro');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefTiposRegistro ON');
        DB::table('RefTiposRegistro')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefTiposRegistro OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => 1, 'Descripcion' => 'SIHCE Primer Nivel' ],
            [ 'Codigo' => 2, 'Descripcion' => 'SIHCE Hospitalario' ],
            [ 'Codigo' => 3, 'Descripcion' => 'Refcon' ],
            [ 'Codigo' => 4, 'Descripcion' => 'SIHCE Externos' ],
            [ 'Codigo' => 5, 'Descripcion' => 'Proceso RENIEC' ],
            [ 'Codigo' => 6, 'Descripcion' => 'Teleatiendo' ],
        ];
    }
}
