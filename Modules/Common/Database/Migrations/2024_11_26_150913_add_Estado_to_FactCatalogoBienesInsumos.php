<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEstadoToFactCatalogoBienesInsumos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->boolean('Estado')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->dropColumn('Estado');
        });
    }
}
