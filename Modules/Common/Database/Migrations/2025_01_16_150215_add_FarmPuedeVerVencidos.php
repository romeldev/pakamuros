<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Permiso;

class AddFarmPuedeVerVencidos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Permiso::create([
            'IdPermiso' => Permiso::max('IdPermiso') + 1,
            'Descripcion' => 'Farmacia - Puede ver medicamentos vencidos',
            'Modulo' => 'Farmacia',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Permiso::where('Descripcion', 'Farmacia - Puede ver medicamentos vencidos')->delete();
    }
}
