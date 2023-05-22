<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEmTriajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('em_triajes', function (Blueprint $table) {
            $table->text('TiempoEfermedad')->nullable();
            $table->text('Relato')->nullable();
            $table->text('Antecedentes')->nullable();
            $table->text('EFGeneral')->nullable();
            $table->text('EFRespiratorio')->nullable();
            $table->text('EFCardiovascular')->nullable();
            $table->text('EFAbdomen')->nullable();
            $table->text('EFNeurologico')->nullable();
            $table->text('EFGentourinario')->nullable();
            $table->text('EFLocomotor')->nullable();
            $table->text('Otros')->nullable();
            $table->text('Evolucion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('em_triajes', function (Blueprint $table) {
            $table->dropColumn('TiempoEfermedad');
            $table->dropColumn('Relato');
            $table->dropColumn('Antecedentes');
            $table->dropColumn('EFGeneral');
            $table->dropColumn('EFRespiratorio');
            $table->dropColumn('EFCardiovascular');
            $table->dropColumn('EFAbdomen');
            $table->dropColumn('EFNeurologico');
            $table->dropColumn('EFGentourinario');
            $table->dropColumn('EFLocomotor');
            $table->dropColumn('Otros');
            $table->dropColumn('Evolucion');
        });
    }
}
