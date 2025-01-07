<?php

use App\Models\Parametros;
use Illuminate\Database\Migrations\Migration;

class AddParametroApiMigrations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Parametros::insert([
            [ 'IdParametro'=>585, 'Tipo' => 'MIGRACIONES', 'Codigo' => 'USERNAME', 'ValorTexto' => '42910316'],
            [ 'IdParametro'=>586, 'Tipo' => 'MIGRACIONES', 'Codigo' => 'PASSWORD', 'ValorTexto' => 'H0sp1tal.j43n'],
            [ 'IdParametro'=>587, 'Tipo' => 'MIGRACIONES', 'Codigo' => 'IP',        'ValorTexto' => '190.119.93.164'],
            [ 'IdParametro'=>588, 'Tipo' => 'MIGRACIONES', 'Codigo' => 'NIVELACCESO', 'ValorTexto' => 'personalizado'],
            [ 'IdParametro'=>589, 'Tipo' => 'MIGRACIONES', 'Codigo' => 'URL',           'ValorTexto' => 'https://ws5.pide.gob.pe/Rest/Pide/Migraciones/CEE?out=json'],
       ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
