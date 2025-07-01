<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\AdminPermission;

class AddPermisoAcreditacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        AdminPermission::createItem('SUSALUD.ACREDITACION', "Acreditación");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AdminPermission::deleteItem('SUSALUD.ACREDITACION', true);
    }
}
