<?php

use Illuminate\Database\Migrations\Migration;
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

        BarReporte::create([
            'Reporte'   => 'Hoja His',
            'id_MenuReporte' => 'ID_HojaHIS',
            'MODULO' => 'HIS'
        ]);
    }


    public function down()
    {
        BarReporte::where('id_MenuReporte', 'ID_ProductividadHIS')->delete();
        BarReporte::where('id_MenuReporte', 'ID_HojaHIS')->delete();
    }
}
