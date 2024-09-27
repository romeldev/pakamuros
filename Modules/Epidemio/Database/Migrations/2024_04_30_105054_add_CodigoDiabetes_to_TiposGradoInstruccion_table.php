<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesTipoGradoInstruccionTableSeeder;

class AddCodigoDiabetesToTiposGradoInstruccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 3)->nullable();
            });
        }
        $seeder = new DiabetesTipoGradoInstruccionTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
