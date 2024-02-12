<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\MotivoReferencia;

class MotivoReferenciaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.MotivoReferencia::tableName().' ON');

        foreach ($this->data() as $row) {
            MotivoReferencia::updateOrCreate(
                ['IdMotivoReferencia' => $row['IdMotivoReferencia']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.MotivoReferencia::tableName().' OFF');
    }

    public function data()
    {
        return [
            [
                "IdMotivoReferencia" => 1,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA (POR EL NIVEL DEL EESS)"
            ],
            [
                "IdMotivoReferencia" => 2,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO ESPECIALISTA"
            ],
            [
                "IdMotivoReferencia" => 3,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR  CARECER DE DETERMINADO INSUMO"
            ],
            [
                "IdMotivoReferencia" => 4,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR NO CONTAR CON DETERMINADO SERVICIO OPERATIVO"
            ],
            [
                "IdMotivoReferencia" => 5,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO EN REPARACIÓN"
            ],
            [
                "IdMotivoReferencia" => 6,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR SERVICIO SATURADO"
            ],
            [
                "IdMotivoReferencia" => 7,
                "Descripcion" => "POR SER TITULAR ESSALUD"
            ],
            [
                "IdMotivoReferencia" => 8,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO EQUIPO"
            ],
            [
                "IdMotivoReferencia" => 9,
                "Descripcion" => "NO CAPACIDAD RESOLUTIVA POR CARECER DE DETERMINADO INFRAESTRUCTURA"
            ]
        ];
    }
}
