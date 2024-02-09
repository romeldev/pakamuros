<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\EstadoReferencia;

class EstadoReferenciaTableSeeder extends Seeder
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
            [ 'IdEstado' => 1, 'Descripcion' => 'REGISTRADO'],
            [ 'IdEstado' => 2, 'Descripcion' => 'PENDIENTE'],
            [ 'IdEstado' => 3, 'Descripcion' => 'PACIENTE RECIBIDO'],
            [ 'IdEstado' => 4, 'Descripcion' => 'PACIENTE CONTRAREFERIDO'],
            [ 'IdEstado' => 5, 'Descripcion' => 'ANULADO'],
            [ 'IdEstado' => 6, 'Descripcion' => 'DE BAJA'],
            [ 'IdEstado' => 10, 'Descripcion' => 'LOCAL'],
        ];
    }
}
