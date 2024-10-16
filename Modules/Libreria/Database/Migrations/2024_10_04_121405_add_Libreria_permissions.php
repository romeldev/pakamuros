<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddLibreriaPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::make('KG.Libreria', 'Libreria');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $item = ListBarItem::where('Clave', 'Libreria')->first();
        ListBarItem::remove($item->IdListGrupo, $item->Clave);
    }
}
