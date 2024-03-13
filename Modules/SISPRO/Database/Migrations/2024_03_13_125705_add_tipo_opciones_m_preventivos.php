<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTipoOpcionesMPreventivos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('m_preventivos', function (Blueprint $table) {
            $table->string('TipoCampo')->nullable();
            $table->text('OpcionesCampo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('m_preventivos', function (Blueprint $table) {
            $table->dropColumn('TipoCampo');
            $table->dropColumn('OpcionesCampo');
        });
    }
}
