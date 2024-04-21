<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\EstadoSolicitud;

class EstadoSolicitudTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.EstadoSolicitud::tableName().' ON');

        EstadoSolicitud::query()->delete();
        foreach ($this->data() as $row) {
            EstadoSolicitud::updateOrCreate(
                ['IdEstado' => $row['IdEstado']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.EstadoSolicitud::tableName().' OFF');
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
