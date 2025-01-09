<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Common\Database\Seeders\TiposDocHISTableSeeder;

class AddDataTipoDocHis extends Migration
{

    public function up()
    {
        (new TiposDocHISTableSeeder())->run();
        DB::table('HisAtenciones')->where('IdEtnia',80)->update(['IdEtnia'=> 58]);
    }


    public function down()
    {
        DB::table('TiposDocHIS')->delete();
        DB::table('HisAtenciones')->where('IdEtnia',58)->update(['IdEtnia'=> 80]);
    }
}
