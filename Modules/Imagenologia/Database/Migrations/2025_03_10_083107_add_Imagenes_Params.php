<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddImagenesParams extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Parametro::insert([
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => 'DICOM_SRV',
                'Codigo' => 'UrlService',
                'ValorTexto' => 'http://172.16.100.65:8181',
                'Descripcion' => 'URL del servicio de la API de Imagenes',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Parametro::where('Tipo', 'DICOM_SRV')->delete();
    }
}
