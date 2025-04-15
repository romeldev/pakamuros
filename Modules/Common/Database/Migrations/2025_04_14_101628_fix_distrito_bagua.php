<?php

use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Distritos;

class FixDistritoBagua extends Migration
{

    public function up()
    {
        Distritos::where('IdDistrito',10201)->update([
            'Nombre' => 'Bagua',
            'CodigoDiabetes' => '010201',

        ]);

        Distritos::where('IdDistrito',10206)->update([
            'CodigoDiabetes' => '010206',

        ]);
    }

    public function down()
    {
        Distritos::where('IdDistrito',10201)->update([
            'Nombre' => 'La Peca',
            'CodigoDiabetes' => '010206',
        ]);

        Distritos::where('IdDistrito',10206)->update([
            'CodigoDiabetes' => null,

        ]);
    }
}
