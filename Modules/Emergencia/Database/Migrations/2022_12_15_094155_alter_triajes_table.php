<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTriajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('em_triajes', function($table) {
            $table->string('AcompanianteParentesco')->nullable();
            $table->string('Acompaniante')->nullable();
            $table->string('Telefono')->nullable();
            $table->string('FechaNacimiento')->nullable();
            $table->text('Observacion')->nullable();
            $table->foreignId('IdCausaExternaMorbilidad')->nullable();
            $table->foreignId('IdResponsable')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('em_triajes', function($table) {
            $table->dropColumn('AcompanianteParentesco');
            $table->dropColumn('Acompaniante');
            $table->dropColumn('Telefono');
            $table->dropColumn('FechaNacimiento');
            $table->dropColumn('Observacion');
            $table->dropColumn('IdCausaExternaMorbilidad');
            $table->dropColumn('IdResponsable');
        });
    }
}
