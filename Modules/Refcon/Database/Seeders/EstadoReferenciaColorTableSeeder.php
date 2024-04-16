<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\EstadoReferencia;

class EstadoReferenciaColorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.EstadoReferencia::tableName().' ON');

        EstadoReferencia::query()->delete();
        foreach ($this->data() as $row) {
            EstadoReferencia::updateOrCreate(
                ['IdEstado' => $row['IdEstado']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.EstadoReferencia::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => EstadoReferencia::BAJA, 'Descripcion' => 'BAJA', 'Color' => '#BE3939', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoReferencia::REGISTRADO, 'Descripcion' => 'REGISTRADO', 'Color' => '#000103', 'Ref' => true, 'Con' => true ],
            [ 'IdEstado' => EstadoReferencia::PENDIENTE, 'Descripcion' => 'PENDIENTE', 'Color' => '#960232', 'Ref' => true, 'Con' => true ],	
            [ 'IdEstado' => EstadoReferencia::ACEPTADO, 'Descripcion' => 'ACEPTADO', 'Color' => '#277802', 'Ref' => true, 'Con' => true ],	
            [ 'IdEstado' => EstadoReferencia::RECHAZADO, 'Descripcion' => 'RECHAZADO', 'Color' => '#848180', 'Ref' => true, 'Con' => false ],	
            [ 'IdEstado' => EstadoReferencia::RECIBIDO, 'Descripcion' => 'RECIBIDO', 'Color' => '#0080FF', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoReferencia::CITADO, 'Descripcion' => 'CITADO', 'Color' => '#964499', 'Ref' => true, 'Con' => true ],
            [ 'IdEstado' => EstadoReferencia::CONTRAREFERIDO, 'Descripcion' => 'CONTRAREFERIDO', 'Color' => '#CCAA33', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoReferencia::OBSERVADO, 'Descripcion' => 'OBSERVADO', 'Color' => '#FA8233', 'Ref' => true, 'Con' => false ],
            [ 'IdEstado' => EstadoReferencia::LOCAL, 'Descripcion' => 'LOCAL', 'Color' => null , 'Ref' => true, 'Con' => false],
        ];
    }
}
