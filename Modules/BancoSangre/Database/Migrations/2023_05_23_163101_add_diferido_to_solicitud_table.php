<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDiferidoToSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            $table->boolean('diferido')->default(false)->after('fechaSolicitud');
            $table->text('motivo_diferido')->nullable()->after('diferido');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bs_solicitudes', function (Blueprint $table) {
            $table->dropColumn('diferido');
            $table->dropColumn('motivo_diferido');
        });
    }
}
