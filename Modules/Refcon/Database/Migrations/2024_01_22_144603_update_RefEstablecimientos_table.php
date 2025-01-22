<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRefEstablecimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Establecimientos', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Establecimientos', 'CodigoSusalud') ){
                $table->string('CodigoSusalud', 8)->nullable();      
            }
        });

        $sql = "UPDATE Establecimientos SET CodigoSusalud = RIGHT(REPLICATE('0', 8) + CAST(Codigo AS VARCHAR(8)), 8);";
        \DB::connection('sigh')->statement($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Establecimientos', function (Blueprint $table) {
            if( Schema::connection('sigh')->hasColumn('Establecimientos', 'CodigoSusalud') ){
                $table->dropColumn('CodigoSusalud');    
            }
        });
    }
}
