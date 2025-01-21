<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Models\Maestro\Estado;

class CreateRefEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefEstados', function (Blueprint $table) {
            $table->id('IdEstado');
            $table->string('Descripcion');
            $table->string('Color')->nullable();
            $table->string('Tipo', 2);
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
        Schema::dropIfExists('RefEstadosSolicitud');

        Schema::dropIfExists('RefEstados');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefEstados ON');
        DB::table('RefEstados')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefEstados OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => Estado::BAJA, 'Descripcion' => 'BAJA', 'Color' => '#BE3939', 'Tipo' => 'R' ],
            [ 'IdEstado' => Estado::REGISTRADO, 'Descripcion' => 'REGISTRADO', 'Color' => '#000103', 'Tipo' => 'RC' ],
            [ 'IdEstado' => Estado::PENDIENTE, 'Descripcion' => 'PENDIENTE', 'Color' => '#960232', 'Tipo' => 'RC' ],	
            [ 'IdEstado' => Estado::ACEPTADO, 'Descripcion' => 'ACEPTADO', 'Color' => '#277802', 'Tipo' => 'RC' ],	
            [ 'IdEstado' => Estado::RECHAZADO, 'Descripcion' => 'RECHAZADO', 'Color' => '#848180', 'Tipo' => 'R' ],	
            [ 'IdEstado' => Estado::RECIBIDO, 'Descripcion' => 'RECIBIDO', 'Color' => '#0080FF', 'Tipo' => 'R' ],
            [ 'IdEstado' => Estado::CITADO, 'Descripcion' => 'CITADO', 'Color' => '#964499', 'Tipo' => 'RC' ],
            [ 'IdEstado' => Estado::CONTRAREFERIDO, 'Descripcion' => 'CONTRAREFERIDO', 'Color' => '#CCAA33', 'Tipo' => 'R' ],
            [ 'IdEstado' => Estado::OBSERVADO, 'Descripcion' => 'OBSERVADO', 'Color' => '#FA8233', 'Tipo' => 'R' ],
            [ 'IdEstado' => Estado::LOCAL, 'Descripcion' => 'LOCAL', 'Color' => null , 'Tipo' => 'R' ],
        ];
    }
}
