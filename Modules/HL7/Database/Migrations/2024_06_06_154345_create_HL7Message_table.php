<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHL7MessageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('HL7Messages', function (Blueprint $table) {
            $table->id('IdMessage');
            $table->string('Type');
            $table->string('Event');
            $table->longText('Message')->nullable();
            $table->longText('MessageResponse')->nullable();
            $table->string('OriAddress')->nullable();
            $table->string('DestAddress')->nullable();
            $table->unsignedBigInteger('IdPaciente')->nullable();
            $table->unsignedBigInteger('IdCuenta')->nullable();
            $table->unsignedBigInteger('IdReceta')->nullable();
            $table->unsignedBigInteger('IdItem')->nullable();
            $table->unsignedBigInteger('FillerOrderNumber')->nullable();
            $table->unsignedInteger('IdMessageParent')->nullable();
            $table->boolean('Estado')->default(true);
            $table->boolean('Procesado')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('HL7Messages');
    }
}
