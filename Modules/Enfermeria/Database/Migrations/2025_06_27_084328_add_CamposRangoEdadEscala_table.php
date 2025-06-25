<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCamposRangoEdadEscalaTable extends Migration
{
    public function up()
    {
        // Paso 1: Agregar las nuevas columnas
        Schema::table('EnfEscala', function (Blueprint $table) {
            $table->float('Menor')->nullable()->after('Descripcion');
            $table->float('Mayor')->nullable()->after('Menor');
            $table->integer('IdEdadMenor')->nullable();
            $table->integer('IdEdadMayor')->nullable();
        });

        // Paso 2: Insertar los datos específicos
        $datos = [
            [29, 120, 3, 6],
            [29, 120, 3, 6],
            [0, 120, 1, 6],
            [15, 120, 6, 6],
            [15, 120, 6, 6],
            [0, 120, 1, 6],
            [0, 2, 1, 3],
            [0, 28, 1, 3],
            [0, 2, 1, 3],
            [15, 120, 6, 6],
            [2, 120, 6, 6],
            [0, 120, 1, 6],
            [15, 120, 6, 6],
            [6, 120, 6, 6],
            [29, 120, 3, 6],
            [15, 120, 6, 6],
            [28, 40, 4, 4],
            [15, 120, 6, 6]
        ];

        // Obtener todos los IDs existentes en orden
        $ids = DB::table('EnfEscala')->orderBy('Id')->pluck('Id')->toArray();

        // Actualizar cada registro con los datos correspondientes
        foreach ($ids as $index => $id) {
            if (isset($datos[$index])) {
                DB::table('EnfEscala')
                    ->where('Id', $id)
                    ->update([
                        'Menor' => $datos[$index][0],
                        'Mayor' => $datos[$index][1],
                        'IdEdadMenor' => $datos[$index][2],
                        'IdEdadMayor' => $datos[$index][3]
                    ]);
            }
        }
    }

    public function down()
    {
        Schema::table('EnfEscala', function (Blueprint $table) {
            $table->dropColumn('Menor');
            $table->dropColumn('Mayor');
            $table->dropColumn('IdEdadMenor');
            $table->dropColumn('IdEdadMayor');
        });
    }
}