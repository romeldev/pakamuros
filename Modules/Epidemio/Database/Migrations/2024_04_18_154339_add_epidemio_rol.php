<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddEpidemioRol extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::make('EP.Diabetes', 'Diabetes');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::where('Clave', 'Diabetes')->delete();
    }
}
