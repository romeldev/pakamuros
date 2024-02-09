<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('fuas', 'Observaciones')) {
                $table->dropColumn('Observaciones');
            }

            if (!Schema::connection('sispro')->hasColumn('fuas', 'Observacion')) {
                $table->text('Observacion')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            $table->dropColumn('Observacion');
        });
    }
}
