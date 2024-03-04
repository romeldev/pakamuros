<?php

use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddOdontoEstomatologiaToPuntosCarga extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $maxId = (int)PuntoCarga::max('IdPuntoCarga');
        PuntoCarga::insert([
            'IdPuntoCarga' => $maxId + 1,
            'Descripcion' => 'Odontoestomatología',
            'GeneraOrdenMedica' => 1,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        PuntoCarga::where('Descripcion', 'Odontoestomatología')->delete();
    }
}
