<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\BarReporte;

class AddHisProgramasListBarReporte extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        BarReporte::create([
            'Reporte'   => 'His Programas',
            'id_MenuReporte' => 'ID_HIS_PROGRAMAS',
            'MODULO' => 'HIS'
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        BarReporte::where('id_MenuReporte', 'ID_HIS_PROGRAMAS')->delete();
    }
}
