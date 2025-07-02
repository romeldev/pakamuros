<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoPermiteDerivarServiciosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            $table->boolean('NoPermiteDerivar')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::connection('sigh')->table('servicios', function (Blueprint $table) {
            $table->dropColumn('NoPermiteDerivar');
        });
    }
}
