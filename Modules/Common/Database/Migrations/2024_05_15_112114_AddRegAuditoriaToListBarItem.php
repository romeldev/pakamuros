<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarItem;

class AddRegAuditoriaToListBarItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ListBarItem::generate(1300, 'AuditoriaSistema', 'Auditoria del sistema');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarItem::remove(1300, 'AuditoriaSistema');
    }
}
