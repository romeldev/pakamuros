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
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'TieneAlergias') ){
                $table->string('TieneAlergias')->nullable();
            }
            if( !Schema::connection('sigh')->hasColumn('Pacientes', 'TieneAlergias') ){
                $table->text('Alergias')->nullable();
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
            $table->dropColumn('TieneAlergias');
            $table->dropColumn('Alergias')->nullable();
        });
    }
}
