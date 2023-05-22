<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPasswordToEmpleadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_sigh')->table('Empleados', function (Blueprint $table) {
            $table->string('password')
                ->after('session_id')
                ->nullable()
                ->default(null)
                ->comment('primary password for the users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_sigh')->table('Empleados', function (Blueprint $table) {
            $table->dropColumn('password');
        });
    }
}
