<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumPrecioInTiposGravedadAtencion extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('TiposGravedadAtencion', function (Blueprint $table) {
            $table->decimal('Precio', 8, 2)->nullable();
        });

        // Mapeo de valores específicos por IdTipoGravedad
        $preciosPorId = [
            1 => 68.66,   // Para IdTipoGravedad = 1
            2 => 71.95,   // Para IdTipoGravedad = 2
            3 => 117.41,  // Para IdTipoGravedad = 3
            4 => 201.50   // Para IdTipoGravedad = 4
        ];

        foreach ($preciosPorId as $id => $precio) {
            DB::connection('sigh')
                ->table('TiposGravedadAtencion')
                ->where('IdTipoGravedad', $id)
                ->update(['Precio' => $precio]);
        }
    }


    public function down()
    {
        Schema::connection('sigh')->table('TiposGravedadAtencion', function (Blueprint $table) {
            $table->dropColumn('Precio');
        });
    }
}
