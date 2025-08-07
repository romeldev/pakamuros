<?php

use App\SIGH\Models\Maestra\ClasificacionDx;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class AddNewClasificacionInClasificacionDiagnosticos extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('ClasificacionDiagnosticos')->insert(['IdClasificacionDx' =>  11,'Descripcion' => 'Egreso Procedimientos']);
    }


    public function down()
    {

        ClasificacionDx::find(11)->delete();

    }
}
