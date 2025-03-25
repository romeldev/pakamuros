<?php

use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddTelesaludInTiposServicios extends Migration
{

    public function up()
    {
        DB::connection('sigh')->table('TiposServicio')->insert([
            'IdTipoServicio' => 9,
            'Descripcion' => 'Telesalud',
            'Abreviatura' => 'TELE',
            'Color' => 'light-blue lighten-2',
        ]);
    }

    public function down()
    {   
        TipoServicio::where('Descripcion','Telesalud')
                        ->where('Abreviatura','TELE')
                        ->first()
                        ->delete();
        
    }
}
