<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesDistritoTableSeeder;

class AddCodigoDiabetesToDistritosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Distritos', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Distritos', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 6)->nullable();
            });
        }
        //call seeder
        $seeder = new DiabetesDistritoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Distritos', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Distritos', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
