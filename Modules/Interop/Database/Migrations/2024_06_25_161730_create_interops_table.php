<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInteropsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interops', function (Blueprint $table) {
            $table->id();
            $table->boolean('active')->default(false);
            $table->uuid('oauth_client_id')->nullable();

            $table->string('pkc_host')->nullable();
            $table->string('pkc_client_id')->nullable();
            $table->string('pkc_client_secret')->nullable();
            $table->datetime('pkc_token_requested_at')->nullable();
            $table->text('pkc_token_value')->nullable();
            $table->integer('pkc_token_expires_in')->nullable();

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
        Schema::dropIfExists('interops');
    }
}
