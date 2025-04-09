<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Models\HisLab;

class AddLabNumerico extends Migration
{

    public function up()
    {   
        HisLab::where('Codigo',999999)->update(['Estado'=>'0']);
        DB::connection('sigh')->table('HisLab')->insert(['Codigo'=>999999, 'Valor'=> '999999', 'Descripcion'=>'Valor Numérico', 'Estado'=>'1']);
    }

    public function down()
    {   
        HisLab::where('Codigo',999999)->where('Valor','999999')->delete();
        HisLab::where('Codigo',999999)->update(['Estado' => '1']);
    }
}
