<?php

use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\TiposDocHIS;

class FixDataTipoDocIdentidad extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DocIdentidad::where('IdDocIdentidad',0)->update(['CodigoHIS' => 5]);

        TiposDocHIS::where('IdDocHis',0)->delete();
        TiposDocHIS::where('IdDocHis',5)->update(['IdDocHis' => 6]);
        TiposDocHIS::insert(
            [
                'IdDocHis' => 5,
                'Codigo' => 'S/ DOCUMENTO',
                'Descripcion' => 'Sin Documento',
                'fg_estado' => 1,
            ]
            );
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
