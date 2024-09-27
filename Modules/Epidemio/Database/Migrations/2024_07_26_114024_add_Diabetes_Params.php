<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Parametro;

class AddDiabetesParams extends Migration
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
                'Tipo' => 'CDC_DIABETES',
                'Codigo' => 'ClientId',
                'ValorTexto' => '9c969ddf454079e3d439973bbab63ea6233e4087',
                'Descripcion' => 'Client ID de la API de CDC Diabetes',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 2,
                'Tipo' => 'CDC_DIABETES',
                'Codigo' => 'ClientSecret',
                'ValorTexto' => '730f75dafd73e047b86acb2dbd74e75dcb93272fa084a9082848f2341aa1abb6',
                'Descripcion' => 'Client Secret de la API de CDC Diabetes',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 3,
                'Tipo' => 'CDC_DIABETES',
                'Codigo' => 'GrantType',
                'ValorTexto' => 'client_credentials',
                'Descripcion' => 'Client grant type de la API de CDC Diabetes',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 4,
                'Tipo' => 'CDC_DIABETES',
                'Codigo' => 'UrlAuth',
                'ValorTexto' => 'https://testservoauth.dge.gob.pe/auth',
                'Descripcion' => 'URL de autenticación de la API de CDC Diabetes',
            ],
            [
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 5,
                'Tipo' => 'CDC_DIABETES',
                'Codigo' => 'UrlService',
                'ValorTexto' => 'https://testapidiabetes.dge.gob.pe',
                'Descripcion' => 'URL del servicio de la API de CDC Diabetes',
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
        Parametro::where('Tipo', 'CDC_DIABETES')->delete();
    }
}
