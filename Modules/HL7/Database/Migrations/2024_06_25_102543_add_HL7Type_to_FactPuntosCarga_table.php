<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Facturacion\Models\PuntoCarga;

class AddHL7TypeToFactPuntosCargaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->string('HL7DefaultType')->nullable();
        });
        PuntoCarga::where('IdPuntoCarga', 20)->update(['HL7DefaultType' => 'US']);
        PuntoCarga::where('IdPuntoCarga', 23)->update(['HL7DefaultType' => 'US']);
        PuntoCarga::where('IdPuntoCarga', 21)->update(['HL7DefaultType' => 'DX']);
        PuntoCarga::where('IdPuntoCarga', 22)->update(['HL7DefaultType' => 'CT']);
        //RADIOGRAFIA COMPUTARIZADA -> CR
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->dropColumn('HL7DefaultType');
        });
    }
}
