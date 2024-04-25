<?php

use App\Models\Admision\TipoDocIdentidad;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoEpidemioToTiposDocIdentidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->string('CodigoEpidemio', 1)->default(3);
        });
        $docs = TipoDocIdentidad::get();
        $dni = $docs->where('IdDocIdentidad', 1)->first();
        $dni->CodigoEpidemio = 1;
        $dni->save();
        $ce = $docs->where('IdDocIdentidad', 2)->first();
        $ce->CodigoEpidemio = 2;
        $ce->save();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposDocIdentidad', function (Blueprint $table) {
            $table->dropColumn('CodigoEpidemio');
        });
    }
}
