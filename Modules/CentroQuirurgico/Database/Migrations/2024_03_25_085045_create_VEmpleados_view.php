<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateVEmpleadosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('CREATE VIEW VEmpleados AS SELECT * FROM SIGH..Empleados');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (DB::select("SELECT OBJECT_ID('VEmpleados', 'V') AS ViewExists")[0]->ViewExists) {
            DB::statement('DROP VIEW VEmpleados');
        }
    }
}
