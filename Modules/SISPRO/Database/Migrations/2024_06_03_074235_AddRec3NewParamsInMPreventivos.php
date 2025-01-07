<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Models\Maestra\Preventivo;

class AddRec3NewParamsInMPreventivos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sispro')->table('m_preventivos')->insert($this->data());
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $codigos = collect($this->data())->pluck('Codigo')->toArray();
        DB::connection('sispro')->table('m_preventivos')->whereIn('Codigo', $codigos)->delete();
    }

    public function data()
    {
        return [
            [ 'Codigo' => '414', 'Descripcion' => 'HB. Glicosilada (mg/dL)' ],
            [ 'Codigo' => '415', 'Descripcion' => 'Dosaje de albumina en orina (ug/mL)' ],
            [ 'Codigo' => '416', 'Descripcion' => 'Depuración de creatinina (mL/min)' ],
        ];
    }
}
