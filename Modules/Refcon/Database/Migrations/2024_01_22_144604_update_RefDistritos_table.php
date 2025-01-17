<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateRefDistritosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Distritos', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Distritos', 'CodigoReniec') ){
                $table->string('CodigoReniec', 6)->nullable();      
            }
        });

        $sql = "UPDATE Distritos SET CodigoReniec = RIGHT(REPLICATE('0', 6) + CAST(IdReniec AS VARCHAR(6)), 6);";
        \DB::connection('sigh')->statement($sql);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Distritos', function (Blueprint $table) {
            if( Schema::connection('sigh')->hasColumn('Distritos', 'CodigoReniec') ){
                $table->dropColumn('CodigoReniec');    
            }
        });
    }
}
