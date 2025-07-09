<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdOrdenLaboratorioQxRespuestaChecklistTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_respuesta_checklist', function (Blueprint $table) {
                $table->foreignId('IdOrdenLaboratorio')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_respuesta_checklist', function (Blueprint $table) {
             $table->dropColumn('IdOrdenLaboratorio');
        });
    }
}
