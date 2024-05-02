<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DepartamentoTableSeeder;

class AddCodigoEpidemioToDepartamentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Departamentos', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('Departamentos', function (Blueprint $table) {
                $table->string('CodigoEpidemio', 2)->nullable();
            });
        }
        //call seeder
        $seeder = new DepartamentoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('Departamentos', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('Departamentos', function (Blueprint $table) {
                $table->dropColumn('CodigoEpidemio');
            });
        }
    }
}
