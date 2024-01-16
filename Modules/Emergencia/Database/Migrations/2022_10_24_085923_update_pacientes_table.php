<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdatePacientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padreTipoDocumento') ){
                $table->integer('padreTipoDocumento')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padreDocumento') ){
                $table->integer('padreDocumento')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padreApellidoPaterno') ){
                $table->integer('padreApellidoPaterno')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padreApellidoMaterno') ){
                $table->integer('padreApellidoMaterno')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padrePrimerNombre') ){
                $table->integer('padrePrimerNombre')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'padreSegundoNombre') ){
                $table->integer('padreSegundoNombre')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'Estado') ){
                $table->integer('Estado')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->dropColumn('padreTipoDocumento');
            $table->dropColumn('padreDocumento');
            $table->dropColumn('padreApellidoPaterno');
            $table->dropColumn('padreApellidoMaterno');
            $table->dropColumn('padrePrimerNombre');
            $table->dropColumn('padreSegundoNombre');
        });
    }
}
