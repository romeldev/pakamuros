<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\TipoGradoInstruccionTableSeeder;

class AddCodigoEpidemioToTiposGradoInstruccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
                $table->string('CodigoEpidemio', 3)->nullable();
            });
        }
        $seeder = new TipoGradoInstruccionTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
                $table->dropColumn('CodigoEpidemio');
            });
        }
    }
}
