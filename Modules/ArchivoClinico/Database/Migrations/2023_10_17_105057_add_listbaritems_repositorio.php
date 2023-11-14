<?php

use App\Models\Authorization\ListItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddListbaritemsRepositorio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $records = [
            ['Texto' => 'REPO S/CUENTA', 'Clave' => 'KA.RISC', 'IdListGrupo' => 500, 'Indice' => 4, 'KeyIcon' => 'HistoriaClinica'],
            ['Texto' => 'REPO INF.', 'Clave' => 'KA.RI', 'IdListGrupo' => 500, 'Indice' => 5, 'KeyIcon' => 'HistoriaClinica'],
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
        ListItem::whereIn('Clave', ['KA.RISC', 'KA.RI'])->delete();
    }
}
