<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMedicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Medicos', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Medicos', 'IdEspecialidad')) {
                $table->foreignId('IdEspecialidad')->nullable();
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
        Schema::connection('sigh')->table('Medicos', function (Blueprint $table) {
            $table->dropColumn('IdEspecialidad');
        });
    }
}
