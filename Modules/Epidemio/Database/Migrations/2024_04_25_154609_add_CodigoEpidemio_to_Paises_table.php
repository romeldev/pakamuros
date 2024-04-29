<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\PaisDatabaseSeeder;

class AddCodigoEpidemioToPaisesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Paises', function (Blueprint $table) {
            $table->string('CodigoEpidemio', 3)->nullable();
        });
        //call seeder
        $seeder = new PaisDatabaseSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Paises', function (Blueprint $table) {
            $table->dropColumn('CodigoEpidemio');
        });
    }
}
