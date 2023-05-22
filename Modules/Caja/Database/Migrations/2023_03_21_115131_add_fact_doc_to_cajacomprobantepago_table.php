<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFactDocToCajacomprobantepagoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaComprobantesPago', function (Blueprint $table) {
            $table->string('fact_doc_id', 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CajaComprobantesPago', function (Blueprint $table) {
            $table->dropColumn('fact_doc_id');
        });
    }
}
