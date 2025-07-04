<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddConvenioToIafasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('SUSALUD_SSTM_IAFAS', function (Blueprint $table) {
            if (!Schema::hasColumn('SUSALUD_SSTM_IAFAS', 'HAY_CONVENIO')) {
                $table->boolean('HAY_CONVENIO')->nullable();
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
         Schema::table('SUSALUD_SSTM_IAFAS', function (Blueprint $table) {
            if (Schema::hasColumn('SUSALUD_SSTM_IAFAS', 'HAY_CONVENIO')) {
                $table->dropColumn('HAY_CONVENIO');
            }
        });
    }
}
