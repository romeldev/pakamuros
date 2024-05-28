<?php

use App\Models\Authorization\RolItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddRegContrareferenciaToListBarItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::updateOrCreate(
            [
                'IdListGrupo' => 2009,
                'Clave' => 'Contrareferencias',
            ],
            [
            'IdListGrupo' => 2009,
            'Texto' => 'Contrareferencias',
            'Clave' => 'Contrareferencias',
            'Indice' => 4,
            'KeyIcon' => '',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // validar si esta enlazado a roles
        $listBarItem = ListBarItem::where([
            'IdListGrupo' => 2009,
            'Clave' => 'Contrareferencias',
        ])->first();

        if($listBarItem) {
            RolItem::where([
                'IdListItem' => $listBarItem->IdListItem,
            ])->delete();
        }

        ListBarItem::where([
            'IdListGrupo' => 2009,
            'Clave' => 'Contrareferencias',
        ])->delete();
    }
}
