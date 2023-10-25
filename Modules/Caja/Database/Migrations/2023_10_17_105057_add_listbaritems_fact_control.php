<?php

use App\Models\Authorization\ListItem;
use Illuminate\Database\Migrations\Migration;

class AddListbaritemsFactControl extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $records = [
            ['Texto' => 'FACT CONTROL', 'Clave' => 'FactControl', 'IdListGrupo' => 700, 'Indice' => 4, 'KeyIcon' => 'HistoriaClinica'],
        ];
        ListItem::insert($records);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListItem::whereIn('Clave', ['FactControl'])->delete();
    }
}
