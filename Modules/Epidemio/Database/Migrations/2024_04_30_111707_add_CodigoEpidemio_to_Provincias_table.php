<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\ProvinciaTableSeeder;

class AddCodigoEpidemioToProvinciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Provincias', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('Provincias', function (Blueprint $table) {
                $table->string('CodigoEpidemio', 4)->nullable();
            });
        }
        $seeder = new ProvinciaTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Provincias', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('Provincias', function (Blueprint $table) {
                $table->dropColumn('CodigoEpidemio');
            });
        }
    }
}
