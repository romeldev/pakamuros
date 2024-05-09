<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesPaisTableSeeder;

class AddCodigoDiabetesToPaisesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Paises', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Paises', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 3)->nullable();
            });
        }
        //call seeder
        $seeder = new DiabetesPaisTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Paises', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Paises', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
