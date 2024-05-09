<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesProvinciaTableSeeder;

class AddCodigoDiabetesToProvinciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Provincias', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Provincias', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 4)->nullable();
            });
        }
        $seeder = new DiabetesProvinciaTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Provincias', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Provincias', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
