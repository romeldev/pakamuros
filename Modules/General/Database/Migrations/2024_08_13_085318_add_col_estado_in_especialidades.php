<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColEstadoInEspecialidades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Especialidades', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Especialidades','Estado')){
                $table->boolean('Estado')->default(1);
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
        Schema::connection('sigh')->table('Especialidades', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Especialidades','Estado')){
                $table->dropColumn('Estado');
            }
        });
    }
}
