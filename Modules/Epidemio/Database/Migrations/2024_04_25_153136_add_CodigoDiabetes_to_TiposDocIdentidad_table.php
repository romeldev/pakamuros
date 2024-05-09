<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Epidemio\Database\Seeders\DiabetesTipoDocumentoTableSeeder;

class AddCodigoDiabetesToTiposDocIdentidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
                $table->string('CodigoDiabetes', 1)->default(3);
            });
        }
        //call seeder
        $seeder = new DiabetesTipoDocumentoTableSeeder();
        $seeder->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::connection('sigh')->hasColumn('TiposDocIdentidad', 'CodigoDiabetes')) {
            Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
                $table->dropColumn('CodigoDiabetes');
            });
        }
    }
}
