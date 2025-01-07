<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Permiso;
use Modules\Common\Models\RolPermiso;

class AddDiabetesEditarEnviadosPermission extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Permiso::insert([
            'IdPermiso' => Permiso::max('IdPermiso') + 1,
            'Descripcion' => 'CDC-Editar Enviados Diabetes',
            'Modulo' => 'Diabetes',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        RolPermiso::whereHas('permiso', function ($query) {
            $query->where('Descripcion', 'CDC-Editar Enviados Diabetes');
        })->delete();
        Permiso::where('Descripcion', 'CDC-Editar Enviados Diabetes')->delete();
    }
}
