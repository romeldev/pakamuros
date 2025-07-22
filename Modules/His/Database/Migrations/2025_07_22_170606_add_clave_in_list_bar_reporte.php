<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\BarReporte;

class AddClaveInListBarReporte extends Migration
{

    public function up()
    {
        BarReporte::create([
            'Reporte'   => 'Productividad His',
            'id_MenuReporte' => 'ID_ProductividadHIS',
            'MODULO' => 'HIS'
        ]);
    }


    public function down()
    {
        BarReporte::where('id_MenuReporte', 'ID_ProductividadHIS')->delete();
    }
}
