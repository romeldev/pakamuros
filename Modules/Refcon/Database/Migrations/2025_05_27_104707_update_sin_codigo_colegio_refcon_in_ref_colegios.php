<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Models\Maestro\Profesion;

class UpdateSinCodigoColegioRefconInRefColegios extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Profesion::where('CodigoColegio',null)
                ->update(['CodigoColegio'=>'00']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
    }
}
