<?php

use App\SIGH\Models\Maestra\EstadoCivil;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoHl7ToTiposEstadoCivilTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposEstadoCivil', function (Blueprint $table) {
            $table->string('CodigoHL7', 1)->nullable();
        });
        EstadoCivil::where('Descripcion', 'Divorciado')->update(['CodigoHL7' => 'D']);
        EstadoCivil::where('Descripcion', 'Soltero')->update(['CodigoHL7' => 'S']);
        EstadoCivil::where('Descripcion', 'Casado')->update(['CodigoHL7' => 'M']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposEstadoCivil', function (Blueprint $table) {
            $table->dropColumn('CodigoHL7');
        });
    }
}
