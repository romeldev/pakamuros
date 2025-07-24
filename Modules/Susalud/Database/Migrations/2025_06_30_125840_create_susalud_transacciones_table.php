<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSusaludTransaccionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SUSALUD_TRANSACCIONES', function (Blueprint $table) {
            $table->id('ID');
            $table->string('REQ_CODE')->nullable();
            $table->json('REQ_BEAN')->nullable();
            $table->text('REQ_XML')->nullable();

            $table->string('RES_CODE')->nullable();
            $table->json('RES_BEAN')->nullable();
            $table->text('RES_XML')->nullable();

            $table->text('ERROR')->nullable();
            $table->timestamp('ATTEMPT_AT', 7)->nullable();
            
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('SUSALUD_TRANSACCIONES');
    }
}
