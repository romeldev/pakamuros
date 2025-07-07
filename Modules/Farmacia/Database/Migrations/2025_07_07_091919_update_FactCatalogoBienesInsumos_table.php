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
            $table->dropIndex(['Codigo']);
        });
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->unique('Codigo');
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
        //create index
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->index('Codigo');
        });
    }
}
