<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Permiso;
use Modules\Common\Models\RolPermiso;

class AddDiabetesSendPermission extends Migration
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
            'Descripcion' => 'CDC-Enviar Diabetes',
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
            $query->where('Descripcion', 'CDC-Enviar Diabetes');
        })->delete();
        Permiso::where('Descripcion', 'CDC-Enviar Diabetes')->delete();
    }
}
