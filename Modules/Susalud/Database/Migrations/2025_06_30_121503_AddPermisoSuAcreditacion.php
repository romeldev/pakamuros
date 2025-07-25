<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\AdminPermission;

class AddPermisoSuAcreditacion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        AdminPermission::createItem('SU.SuAcreditacion', "Acreditación");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AdminPermission::deleteItem('SU.SuAcreditacion', true);
    }
}
