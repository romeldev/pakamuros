<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ChangeDataCamasTable extends Migration
{
    public function up()
    {
        // Actualizar registros existentes
        DB::connection('sigh')->table('EstadosCama')->where('IdEstadoCama', 1)->update([
            'Descripcion' => 'Disponible',
            'Color' => '#2196F3',
        ]);

        DB::connection('sigh')->table('EstadosCama')->where('IdEstadoCama', 2)->update([
            'Descripcion' => 'Inoperativa',
            'Color' => '#9E9E9E',
        ]);
        // '#c39cf5',

        DB::connection('sigh')->table('EstadosCama')->where('IdEstadoCama', 3)->update([
            'Descripcion' => 'Ocupada',
            'Color' => '#FF9800',
        ]);

        // Eliminar el registro con IdEstadoCama = 6
        DB::connection('sigh')->table('EstadosCama')->whereIn('IdEstadoCama', [4, 5, 6])->delete();
    }

    public function down()
    {
        // Restaurar datos anteriores (ajústalo según tus valores originales)
        DB::connection('sigh')->transaction(function () {
            $table = DB::connection('sigh')->table('EstadosCama');

            $rows = [
                [
                    'IdEstadoCama' => 4,
                    'Descripcion'  => 'Necesita Reparación',
                    'Color'        => '#9E9E9E',
                ],
                [
                    'IdEstadoCama' => 5,
                    'Descripcion'  => 'No Disponible',
                    'Color'        => '#9E9E9E',
                ],
                [
                    'IdEstadoCama' => 6,
                    'Descripcion'  => 'Necesita limpieza',
                    'Color'        => '#9E9E9E',
                ],
            ];

            foreach ($rows as $row) {
                // insertar sólo si no existe ese IdEstadoCama
                $exists = $table->where('IdEstadoCama', $row['IdEstadoCama'])->exists();
                if (! $exists) {
                    $table->insert($row);
                }
            }
        });
    }
}
