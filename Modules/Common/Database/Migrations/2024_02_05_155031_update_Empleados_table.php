<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEmpleadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Empleados', 'IdTipoSexo')) {
                $table->foreignId('IdTipoSexo')->nullable();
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
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->dropColumn('IdTipoSexo');
        });
    }
}
