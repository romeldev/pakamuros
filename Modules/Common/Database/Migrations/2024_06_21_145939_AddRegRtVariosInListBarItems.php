<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarGrupo;
use Modules\Common\Models\ListBarItem;

class AddRegRtVariosInListBarItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate('RT', 'RT_VARIOS', 'Varios');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::remove('RT', 'RT_VARIOS');
    }
}
