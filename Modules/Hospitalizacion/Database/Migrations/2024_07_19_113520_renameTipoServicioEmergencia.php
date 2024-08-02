<?php

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class RenameTipoServicioEmergencia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->table('TiposServicio')
            ->where('IdTipoServicio', 2)
            ->update(['Descripcion' => 'Emergencia']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->table('TiposServicio')
            ->where('IdTipoServicio', 2)
            ->update(['Descripcion' => 'Consultorios de Emergencia']);
    }
}
