<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColNotaToPaquetes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('Paquetes', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('Paquetes', 'Nota')) {
                $table->text('Nota')->nullable();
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
        Schema::connection('sispro')->table('Paquetes', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('Paquetes', 'Nota')) {
                $table->dropColumn('Nota');
            }
        });
    }
}
