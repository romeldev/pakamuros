<?php

use App\SIGH\Models\Maestra\DestinoAtencion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddSinTipoIntTiposDestinoAtencion extends Migration
{
    public function up()
    {   
        DB::connection('sigh')->table('TiposDestinoAtencion')
                                ->insert([
                                    'IdDestinoAtencion' => DestinoAtencion::orderBy('IdDestinoAtencion', 'desc')->first()->IdDestinoAtencion + 1,
                                    'Codigo' => 'S', 
                                    'Descripcion' => 'Sin Destino', 
                                    'IdTipoServicio'=> 9,
                                    'id_destinoAseguradoSIS' => 0,

                                ]);
        
    }

    public function down()
    {
        DestinoAtencion::where('Codigo','S')
                        ->where('IdTipoServicio',9)
                        ->first()
                        ->delete();
    }
}
