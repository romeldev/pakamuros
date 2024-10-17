<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdFinanciadorToFuentesFinanciamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FuentesFinanciamiento', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('FuentesFinanciamiento', 'IdFinanciador')) {
                $table->integer('IdFinanciador')->nullable();
            }
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FuentesFinanciamiento', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('FuentesFinanciamiento', 'IdFinanciador')) {
                $table->dropColumn('IdFinanciador');
            }
        });
    }

    public function seed()
    {
        $data =  [
            [ 'IdFuenteFinanciamiento' => 1, 'IdFinanciador' => 1, 'descripcion'=> 'PARTICULAR' ],
            [ 'IdFuenteFinanciamiento' => 3, 'IdFinanciador' => 2, 'descripcion'=> 'SIS' ],
            [ 'IdFuenteFinanciamiento' => 4, 'IdFinanciador' => 4, 'descripcion'=>	'SOAT' ],
            [ 'IdFuenteFinanciamiento' => 5, 'IdFinanciador' => null, 'descripcion'=> 'CREDITO HOSPITALARIO' ],
            [ 'IdFuenteFinanciamiento' => 6, 'IdFinanciador' => 3, 'descripcion'=> 'ESSALUD' ],
            [ 'IdFuenteFinanciamiento' => 7, 'IdFinanciador' => 8, 'descripcion'=> 'SALUDPOL' ],
            [ 'IdFuenteFinanciamiento' => 8, 'IdFinanciador' => 9, 'descripcion'=> 'PRIVADOS' ],
            [ 'IdFuenteFinanciamiento' => 9, 'IdFinanciador' => 10, 'descripcion'=> 'ESTRATEGIA' ],
            [ 'IdFuenteFinanciamiento' => 10, 'IdFinanciador' => null, 'descripcion'=> '-----------------------------' ],
            [ 'IdFuenteFinanciamiento' => 11, 'IdFinanciador' => 5, 'descripcion'=> 'SANIDAD F.A.P' ],
            [ 'IdFuenteFinanciamiento' => 12, 'IdFinanciador' => 6, 'descripcion'=> 'SANIDAD NAVAL' ],
            [ 'IdFuenteFinanciamiento' => 13, 'IdFinanciador' => 7, 'descripcion'=> 'SANIDAD EP' ],
            [ 'IdFuenteFinanciamiento' => 14, 'IdFinanciador' => 10, 'descripcion'=> 'OTROS' ],
            [ 'IdFuenteFinanciamiento' => 15, 'IdFinanciador' => 10, 'descripcion'=> 'LEY DE EMERGENCIA' ],
            [ 'IdFuenteFinanciamiento' => 16, 'IdFinanciador' => 4, 'descripcion'=> 'FONDO MTC-SOAT' ],
        ];

        foreach($data as $row) {

            DB::connection('sigh')->table('FuentesFinanciamiento')
                ->where('IdFuenteFinanciamiento', $row['IdFuenteFinanciamiento'])
                ->update(['IdFinanciador' => $row['IdFinanciador']]);
        }
    }
}
