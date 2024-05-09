<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesDepartamentoTableSeeder;

class AddCodigoDiabetesToDepartamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Departamentos', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Departamentos', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 2)->nullable();
            });
        }
        //call seeder
        $seeder = new DiabetesDepartamentoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Departamentos', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('Departamentos', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
