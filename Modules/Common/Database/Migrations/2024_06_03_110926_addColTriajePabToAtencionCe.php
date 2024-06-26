<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColTriajePabToAtencionCe extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh_ext')->table('atencionesCE', function (Blueprint $table) {
            if (!Schema::connection('sigh_ext')->hasColumn('atencionesCE', 'TriajePab')) {
                $table->string('TriajePab')->nullable();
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
        Schema::connection('sigh_ext')->table('atencionesCE', function (Blueprint $table) {
            if (Schema::connection('sigh_ext')->hasColumn('atencionesCE', 'TriajePab')) {
                $table->dropColumn('TriajePab');
            }
        });
    }
}
