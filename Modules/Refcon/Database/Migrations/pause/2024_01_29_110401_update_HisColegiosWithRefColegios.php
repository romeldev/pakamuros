<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\HisColegio;

class UpdateHisColegiosWithRefColegios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach($this->data() as $row)
        {
            HisColegio::where('IdColegio', $row['IdColegio'])->update(
                ['CodigoRefcon' => $row['CodigoRefcon']]
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach($this->data() as $row)
        {
            HisColegio::where('IdColegio', $row['IdColegio'])->update(
                ['CodigoRefcon' => null ]
            );
        }
    }

    public function data()
    {
        return [
            ['IdColegio' => 1, 'CodigoRefcon' => 1],
            ['IdColegio' => 2, 'CodigoRefcon' => 2],
            ['IdColegio' => 3, 'CodigoRefcon' => 3],
            ['IdColegio' => 4, 'CodigoRefcon' => 4],
            ['IdColegio' => 5, 'CodigoRefcon' => 5],
            ['IdColegio' => 6, 'CodigoRefcon' => 6],
            ['IdColegio' => 7, 'CodigoRefcon' => 7],
            ['IdColegio' => 8, 'CodigoRefcon' => 8],
            ['IdColegio' => 9, 'CodigoRefcon' => 9],
            ['IdColegio' => 10, 'CodigoRefcon' => 10],
            ['IdColegio' => 11, 'CodigoRefcon' => 11],
        ];
    }
}
