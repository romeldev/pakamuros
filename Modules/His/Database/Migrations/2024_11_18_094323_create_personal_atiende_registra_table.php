<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalAtiendeRegistraTable extends Migration
{

    public function up()
    {
        Schema::create('HisPersonalAtiendeRegistra', function (Blueprint $table) {
            $table->unsignedInteger('IdHis')->primary();
            $table->unsignedInteger('IdEmpleadoAt');
            $table->unsignedInteger('IdTipoDocumentoAt');
            $table->string('NroDocumentoAt',12);
            $table->unsignedInteger('IdPaisAt')->nullable();
            $table->unsignedInteger('IdTipoEmpleadoAt');
            $table->unsignedInteger('IdCondicionAt');

            $table->unsignedInteger('IdEmpleadoReg');
            $table->unsignedInteger('IdTipoDocumentoReg');
            $table->string('NroDocumentoReg',12);
            $table->unsignedInteger('IdPaisReg')->nullable();
            $table->unsignedInteger('IdTipoEmpleadoReg');
            $table->unsignedInteger('IdCondicionReg');

            $table->foreign('IdHis')->references('Id')->on('HisAtenciones')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('HisPersonalAtiendeRegistra');
    }
}
