<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColGeneraEnfermedadActualToEvoluciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            if (!Schema::hasColumn('evoluciones', 'GeneraEnfermedadActual')) {
                $table->boolean('GeneraEnfermedadActual')->default(false);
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
        Schema::table('evoluciones', function (Blueprint $table) {
            if (Schema::hasColumn('evoluciones', 'GeneraEnfermedadActual')) {
                $table->dropColumn('GeneraEnfermedadActual');
            }
        });
    }
}
