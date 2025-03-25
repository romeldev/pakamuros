<?php

use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddSinTipoInOrigenesAtencion extends Migration
{

    public function up()
    {   
        DB::connection('sigh')->table('TiposOrigenAtencion')
                                ->insert([
                                    'IdOrigenAtencion' => OrigenAtencion::orderBy('IdOrigenAtencion', 'desc')->first()->IdOrigenAtencion + 1,
                                    'Codigo' => 'S', 
                                    'Descripcion' => 'Sin Tipo', 
                                    'IdTipoServicio'=> '1',

                                ]);
        
    }

    public function down()
    {
        OrigenAtencion::where('Codigo','S')
                        ->where('IdTipoServicio',1)
                        ->first()
                        ->delete();
    }
}
