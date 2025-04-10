<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class addColPayloadToPaquetesFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('paquetes_fuas', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('paquetes_fuas', 'Payload')) {
                $table->json('Payload')->nullable();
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
        Schema::connection('sispro')->table('paquetes_fuas', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('paquetes_fuas', 'Payload')) {
                $table->dropColumn('Payload');
            }
        });
    }
}
