<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFactCatalogoBienesInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->string('Codigo')->unique()->change();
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
            $table->dropUnique(['Codigo']);
            $table->string('Codigo')->change();
        });
    }
}
