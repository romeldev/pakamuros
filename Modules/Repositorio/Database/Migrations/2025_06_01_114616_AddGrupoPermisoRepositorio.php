<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\AdminPermission;
use Modules\Common\Models\ListBarGrupo;

class AddGrupoPermisoRepositorio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        AdminPermission::createGroup('REPO', 'Repositorio', 0);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AdminPermission::deleteGroup('REPO');
    }
}
