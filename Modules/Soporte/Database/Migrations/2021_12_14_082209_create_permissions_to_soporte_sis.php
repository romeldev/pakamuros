<?php

use App\Models\Configuracion\SubModulo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermissionsToSoporteSis extends Migration
{
    protected $mod_id;
    protected $sub_mod_key;

    public function __construct()
    {
        $this->mod_id      = config('soporte.sisgalen.id_module');
        $this->sub_mod_key = config('soporte.sisgalen.sub_modules_keys.seguros');
    }
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        SubModulo::newSubModulo($this->sub_mod_key, $this->mod_id, "Corregir SIS",2);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        SubModulo::deleteSubModulo($this->sub_mod_key);
    }
}
