<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColPabToEmSignosVitales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('em_signos_vitales', function (Blueprint $table) {
            if (!Schema::hasColumn('em_signos_vitales', 'Pab')) {
                $table->string('Pab')->nullable();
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
        Schema::table('em_signos_vitales', function (Blueprint $table) {
            if (Schema::hasColumn('em_signos_vitales', 'Pab')) {
                $table->dropColumn('Pab');
            }
        });
    }
}
