<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\TipoDocumentoTableSeeder;

class AddCodigoEpidemioToTiposDocIdentidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
                $table->string('CodigoEpidemio', 1)->default(3);
            });
        }
        //call seeder
        $seeder = new TipoDocumentoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'CodigoEpidemio')) {
            Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
                $table->dropColumn('CodigoEpidemio');
            });
        }
    }
}
