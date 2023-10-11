<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddHl7ToExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->string('hl7DeviceIden')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->dropColumn('hl7DeviceIden');
        });
    }
}
