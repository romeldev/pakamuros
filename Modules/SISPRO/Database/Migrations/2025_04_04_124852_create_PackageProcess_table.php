<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePackageProcessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('package_process', function (Blueprint $table) {
            $table->id("IdPackageProcess");
            $table->foreignId("IdPackage")->constrained("paquetes", "IdPaquete");
            $table->dateTime("SentAt")->nullable();
            $table->json("SentResponse")->nullable();
            $table->string("SentStatus")->nullable();

            $table->dateTime("CheckAt")->nullable();
            $table->json("CheckResponse")->nullable();
            $table->string("CheckStatus")->nullable();

            $table->boolean("Finished")->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('package_process');
    }
}
