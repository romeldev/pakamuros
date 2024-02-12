<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Models\Maestra\EstadoFua;

class InsertEstadosFuaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoFua::tableName().' ON');
        EstadoFua::insert([
            'IdEstado' => 6,
            'Descripcion' => 'Pendiente',
            'Color' => '#BA68C8',
        ]);
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoFua::tableName().' OFF');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        EstadoFua::where('IdEstado', 6)->delete();
    }
}
