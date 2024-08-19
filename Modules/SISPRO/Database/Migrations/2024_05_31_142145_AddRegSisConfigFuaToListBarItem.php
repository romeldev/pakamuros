<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddRegSisConfigFuaToListBarItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate(2000, 'SisConfigFua', 'Configurar FUA');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::remove(2000, 'SisConfigFua');
    }
}
