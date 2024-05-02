<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DistritoTableSeeder;

class AddCodigoEpidemioToDistritosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('Distritos', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('Distritos', function (Blueprint $table) {
                $table->string('CodigoEpidemio', 6)->nullable();
            });
        }
        //call seeder
        $seeder = new DistritoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Distritos', function (Blueprint $table) {

        });
    }
}
