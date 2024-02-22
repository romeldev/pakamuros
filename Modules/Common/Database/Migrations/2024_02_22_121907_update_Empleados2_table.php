<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\Empleado;

class UpdateEmpleados2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('Empleados', 'NroDocumento')) {
                $table->string('NroDocumento')->nullable();
            }
        });

        $this->migrateData();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->dropColumn('NroDocumento');
        });
    }

    public function migrateData()
    {
        $empleados = Empleado::all();

        foreach ($empleados as $empleado) {
            $empleado->NroDocumento = $empleado->DNI;
            $empleado->save();
        }
    }
}
