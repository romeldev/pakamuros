<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdReferenciarefconReferencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('RefReferencias', function (Blueprint $table) {
            $table->string('IdReferenciaRefcon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('RefReferencias', function (Blueprint $table) {
            $table->dropColumn('IdReferenciaRefcon');
        });
    }
}
