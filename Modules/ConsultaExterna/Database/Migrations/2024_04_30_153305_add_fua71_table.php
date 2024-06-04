<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFua71Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->unsignedBigInteger('IdAtencionV')->nullable();
            $table->unsignedBigInteger('IdRecetaV')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Atenciones', function (Blueprint $table) {
            $table->dropColumn('IdAtencionV');
            $table->dropColumn('IdRecetaV');
        });
    }
}
