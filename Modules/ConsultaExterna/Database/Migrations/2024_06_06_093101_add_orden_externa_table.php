<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrdenExternaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Atenciones', 'OrdenExterna')) {
                $table->boolean("OrdenExterna")->default(0);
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
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('Atenciones', 'OrdenExterna')) {
                $table->dropColumn('OrdenExterna');
            }
        });
    }
}
