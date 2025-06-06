<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\AdminPermission;

class AddPermisoRepositorioResource extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        AdminPermission::createItem('REPO.RECURSOS_FHIR', "Recursos FHIR");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AdminPermission::deleteItem('REPO.RECURSOS_FHIR', true);
    }
}
