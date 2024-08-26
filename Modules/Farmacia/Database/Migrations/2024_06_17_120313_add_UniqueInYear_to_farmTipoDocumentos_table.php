<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Farmacia\Models\TipoDocumento;

class AddUniqueInYearToFarmTipoDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmTipoDocumentos', function (Blueprint $table) {
            $table->boolean('UniqueInYear')->default(false);
        });
        TipoDocumento::whereIn('idTipoDocumento', [
            14, // orden de compra
            15, // pedido provisional
            24, //pecosa
        ])->update(['UniqueInYear' => true]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmTipoDocumentos', function (Blueprint $table) {
            $table->dropColumn('UniqueInYear');
        });
    }
}
