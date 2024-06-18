<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddRegMasivoInListBarItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate(2000, 'SisMasivo', 'Registro Masivo');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::remove(2000, 'SisMasivo');
    }
}
