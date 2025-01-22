<?php

use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Database\Migrations\Migration;

class ChangeCodigoSisTiposDocIdentidad extends Migration
{

    public function up()
    {   
        DocIdentidad::whereIn("IdDocIdentidad",[8,9])->update([ 'CodigoSIS' => 2 ]);
        
    }


    public function down()
    {
        DocIdentidad::whereIn("IdDocIdentidad",[8,9])->update([ 'CodigoSIS' => 1 ]);
    }
}
