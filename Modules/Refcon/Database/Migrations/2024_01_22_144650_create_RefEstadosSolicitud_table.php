<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Models\EstadoSolicitud;

class CreateRefEstadosSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefEstadosSolicitud', function (Blueprint $table) {
            $table->id('IdEstado');
            $table->string('Descripcion');
            $table->string('Color')->nullable();
            $table->boolean('Ref')->default(true);
            $table->boolean('Con')->default(true);
            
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
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefEstadosSolicitud ON');
        DB::table('RefEstadosSolicitud')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefEstadosSolicitud OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => EstadoSolicitud::BAJA, 'Descripcion' => 'BAJA', 'Color' => '#BE3939', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoSolicitud::REGISTRADO, 'Descripcion' => 'REGISTRADO', 'Color' => '#000103', 'Ref' => true, 'Con' => true ],
            [ 'IdEstado' => EstadoSolicitud::PENDIENTE, 'Descripcion' => 'PENDIENTE', 'Color' => '#960232', 'Ref' => true, 'Con' => true ],	
            [ 'IdEstado' => EstadoSolicitud::ACEPTADO, 'Descripcion' => 'ACEPTADO', 'Color' => '#277802', 'Ref' => true, 'Con' => true ],	
            [ 'IdEstado' => EstadoSolicitud::RECHAZADO, 'Descripcion' => 'RECHAZADO', 'Color' => '#848180', 'Ref' => true, 'Con' => false ],	
            [ 'IdEstado' => EstadoSolicitud::RECIBIDO, 'Descripcion' => 'RECIBIDO', 'Color' => '#0080FF', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoSolicitud::CITADO, 'Descripcion' => 'CITADO', 'Color' => '#964499', 'Ref' => true, 'Con' => true ],
            [ 'IdEstado' => EstadoSolicitud::CONTRAREFERIDO, 'Descripcion' => 'CONTRAREFERIDO', 'Color' => '#CCAA33', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoSolicitud::OBSERVADO, 'Descripcion' => 'OBSERVADO', 'Color' => '#FA8233', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoSolicitud::LOCAL, 'Descripcion' => 'LOCAL', 'Color' => null , 'Ref' => true, 'Con' => false],
        ];
    }
}
