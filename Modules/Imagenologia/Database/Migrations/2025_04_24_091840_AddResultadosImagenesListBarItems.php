<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;
use App\Models\Authorization\RolItem;

class AddResultadosImagenesListBarItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate(1900, 'ImagEstudios', 'Resultados de Estudios');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        RolItem::whereHas('item', function ($query) {
            $query->where('Clave', 'FarmHojaDevolucion');
        })->delete();
        ListBarItem::remove(1900, 'ImagEstudios');
    }
}
