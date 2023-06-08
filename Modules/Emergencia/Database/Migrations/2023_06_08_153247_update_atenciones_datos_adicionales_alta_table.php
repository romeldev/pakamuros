<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAtencionesDatosAdicionalesAltaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDatosAdicionalesAlta', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('AtencionesDatosAdicionalesAlta', 'ProcQuirurgicos') ){
                $table->text('ProcQuirurgicos')->nullable();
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
        Schema::connection('sigh')->table('AtencionesDatosAdicionalesAlta', function (Blueprint $table) {
            $table->dropColumn('ProcQuirurgicos');
        });
    }
}
