<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Permiso;

class AddFarmPuedeVerStock extends Migration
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
            'Descripcion' => 'Farmacia - Puede ver stock de medicamentos',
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
        Permiso::where('Descripcion', 'Farmacia - Puede ver stock de medicamentos')->delete();
    }
}
