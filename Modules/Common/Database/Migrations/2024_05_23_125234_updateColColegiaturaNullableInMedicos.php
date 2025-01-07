<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateColColegiaturaNullableInMedicos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Medicos', function (Blueprint $table) {
            $table->string('Colegiatura')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Medicos', function (Blueprint $table) {
            $table->string('Colegiatura')->nullable(false)->change();
        });
    }
}
