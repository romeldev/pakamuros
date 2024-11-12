<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasJsonTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FuasJson', function (Blueprint $table) {
            $table->id('IdFuaJson');
            $table->foreignId('IdFua');
            $table->json('Payload');
            $table->string('Status')->nullable();
            $table->string('Guid')->nullable();
            $table->string('ResponseCode')->nullable();
            $table->json('ResponsePayload')->nullable();
            $table->dateTime('SentAt')->nullable();
            $table->dateTime('StatusCheckedAt')->nullable();
            $table->json('StatusPayload')->nullable();

            $table->timestamp('CreatedAt')->nullable();
            $table->timestamp('UpdatedAt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return voidd
     */
    public function down()
    {
        Schema::dropIfExists('FuasJson');
    }
}
