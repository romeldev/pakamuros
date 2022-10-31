<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPadreColumnsToPacientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('pacientes', function (Blueprint $table) {
            // dd( !Schema::connection('sigh')->hasColumn('pacientes', 'padreTipoDocumento') );
            $table->integer('padreTipoDocumento')->nullable();
            $table->text('padreDocumento')->nullable();
            $table->text('padreApellidoPaterno')->nullable();
            $table->text('padreApellidoMaterno')->nullable();
            $table->text('padrePrimerNombre')->nullable();
            $table->text('padreSegundoNombre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('pacientes', function (Blueprint $table) {
            $table->dropColumn('padreTipoDocumento');
            $table->dropColumn('padreDocumento');
            $table->dropColumn('padreApellidoPaterno');
            $table->dropColumn('padreApellidoMaterno');
            $table->dropColumn('padrePrimerNombre');
            $table->dropColumn('padreSegundoNombre');
        });
    }
}
