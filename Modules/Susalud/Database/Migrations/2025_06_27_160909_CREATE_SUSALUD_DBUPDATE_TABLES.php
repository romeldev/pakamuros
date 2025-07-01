<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Susalud\Database\Seeders\DbUpdateSeeder;

class CREATESUSALUDDBUPDATETABLES extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SUSALUD_HOMOCAMPOSCATALOGO', function (Blueprint $table) {
            $table->id('ID');
            $table->string('DE_CAMTAB')->nullable();
            $table->string('DE_TABCATA')->nullable();
            $table->string('CO_TABCATA')->nullable();
            $table->string('DE_LENCAM')->nullable();
            $table->string('DE_CLAVPRIM')->nullable();
            $table->string('DE_VALPREDE')->nullable();
            $table->string('DE_TIPODATO')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });

        Schema::create('SUSALUD_HOMOTABLASCATALOGO', function (Blueprint $table) {
            $table->id('ID');
            $table->string('CO_TABCATA')->nullable();
            $table->string('NU_TABCATA')->nullable();
            $table->string('NO_TABCATA')->nullable();
            $table->string('DE_TABPAD')->nullable();
            $table->string('DE_BASEDATOS')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });

        Schema::create('SUSALUD_SCRIPT_VERSION', function (Blueprint $table) {
            $table->id('ID');
            $table->string('CO_VERSION')->nullable();
            $table->string('DE_TIPO')->nullable();
            $table->string('DE_ESTADO')->nullable();
            $table->string('DE_TABLA')->nullable();
            $table->string('DE_CODIGO')->nullable();
            $table->string('DE_SCRIPT')->nullable();
            $table->string('NU_ITEM')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });

        Schema::create('SUSALUD_VERSION_ACTUAL', function (Blueprint $table) {
            $table->id('ID');
            $table->string('DE_VERSION')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });

        Schema::create('SUSALUD_VERSIONES', function (Blueprint $table) {
            $table->id('ID');
            $table->timestamp('DE_FECHA', 7)->nullable();
            $table->string('DE_ESTADO')->nullable();
            $table->string('CO_VERSION')->nullable();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });

        ( new DbUpdateSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('SUSALUD_HOMOCAMPOSCATALOGO');
        Schema::dropIfExists('SUSALUD_HOMOTABLASCATALOGO');
        Schema::dropIfExists('SUSALUD_SCRIPT_VERSION');
        Schema::dropIfExists('SUSALUD_VERSION_ACTUAL');
        Schema::dropIfExists('SUSALUD_VERSIONES');
    }
}
