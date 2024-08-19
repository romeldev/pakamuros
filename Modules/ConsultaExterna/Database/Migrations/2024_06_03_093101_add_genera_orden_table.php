<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGeneraOrdenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Servicios', 'GeneraOrden')) {
                $table->boolean("GeneraOrden")->default(0);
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
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('Servicios', 'GeneraOrden')) {
                $table->dropColumn('GeneraOrden');
            }
        });
    }
}
