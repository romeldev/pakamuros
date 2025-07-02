<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\ListBarGrupo;


class AddRegDerivarListBarGrupos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       $last = ListBarGrupo::latest('Indice')->first();
        ListBarGrupo::create([
            'IdListGrupo' => $last->IdListGrupo+1,
            'Texto' => 'Derivaciones',
            'Clave' => 'DCQX',
            'Indice' => ListBarGrupo::latest('Indice')->first()->Indice+1,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        ListBarGrupo::where('Clave', 'DCQX')->delete();
    }
}
