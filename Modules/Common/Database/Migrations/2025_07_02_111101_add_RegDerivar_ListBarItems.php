<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddRegDerivarListBarItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->table('ListBarItems')->insert([
            ['Texto' => 'Derivar Servicios', 'Clave' => 'DerivarServicios', 'IdListGrupo' => 2028, 'Indice'=> 39],
         
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
              DB::connection('sigh')->table('ListBarItems')->where('Clave','DerivarServicios')->where('IdListGrupo',2028)->delete();

    }
}
