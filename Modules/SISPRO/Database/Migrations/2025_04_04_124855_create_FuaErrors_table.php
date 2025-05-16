<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaErrorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_errors', function (Blueprint $table) {
            $table->id("IdFuaError");
            $table->foreignId("IdFua")->constrained("fuas", "IdFua");
            $table->foreignId("IdPackage")->constrained("paquetes", "IdPaquete");
            $table->foreignId("IdPackageProcess")->constrained("package_process", "IdPackageProcess");
            $table->json("Observations")->nullable();
            $table->json("Errors")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_errors');
    }
}
