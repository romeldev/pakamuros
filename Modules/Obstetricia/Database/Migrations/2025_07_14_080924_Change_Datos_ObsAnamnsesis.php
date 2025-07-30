<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeDatosObsAnamnsesis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ObsAnamnesis', function (Blueprint $table) {
            $table->string('Paridad')->nullable()->change();
            $table->text('EvolucionObstetrica')->nullable()->change();
            $table->text('AntecedentesObstetricosImportantes')->nullable()->change();
            $table->text('AntecedentesPatologicos')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         Schema::table('ObsAnamnesis', function (Blueprint $table) {
                $table->string('Paridad')->nullable()->change();
                $table->text('EvolucionObstetrica')->nullable()->change();
                $table->text('AntecedentesObstetricosImportantes')->nullable()->change();
                $table->text('AntecedentesPatologicos')->nullable()->change();


        });

    }
}
