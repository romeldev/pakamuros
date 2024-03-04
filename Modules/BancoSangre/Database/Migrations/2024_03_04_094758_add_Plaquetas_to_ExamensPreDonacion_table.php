<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPlaquetasToExamensPreDonacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bs_examenes_pre_donacion', function (Blueprint $table) {
            $table->integer('plaquetas')->nullable()->after('hemoglobina');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bs_examenes_pre_donacion', function (Blueprint $table) {
            $table->dropColumn('plaquetas');
        });
    }
}
