<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdxToFactOrdenesBienesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactOrdenesBienes', function (Blueprint $table) {
            $table->index('MovNumero', 'IX_FactOrdenesBienesMovNumero');
            $table->index('MovTipo', 'IX_FactOrdenesBienesMovTipo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactOrdenesBienes', function (Blueprint $table) {
            $table->dropIndex('IX_FactOrdenesBienesMovNumero');
            $table->dropIndex('IX_FactOrdenesBienesMovTipo');
        });
    }
}
