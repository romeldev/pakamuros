<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumCodigoSuSaludInTiposDocIdentidadTable extends Migration
{
 
    public function up()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->integer('CodigoSuSalud')->nullable();
        });

        // Actualizar los valores según las especificaciones
        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 1)
            ->update(['CodigoSuSalud' => 1]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 2)
            ->update(['CodigoSuSalud' => 2]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 3)
            ->update(['CodigoSuSalud' => 3]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 4)
            ->update(['CodigoSuSalud' => 4]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 7)
            ->update(['CodigoSuSalud' => 5]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 5)
            ->update(['CodigoSuSalud' => 6]);

        DB::connection('sigh')->table('TiposDocIdentidad')
            ->where('IdDocIdentidad', 0)
            ->update(['CodigoSuSalud' => 7]);
    }

    public function down()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->dropColumn('CodigoSuSalud');
        });
    }
}
