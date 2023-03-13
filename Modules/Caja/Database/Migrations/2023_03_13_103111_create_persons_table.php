<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('identity_document_type_id');
            $table->string('number', 20);
            $table->string('name');
            $table->string('department_id', 2);
            $table->string('province_id', 4);
            $table->string('district_id', 6);
            $table->string('address');
            $table->string('full_address');
            $table->string('condition')->nullable();
            $table->string('state')->nullable();
            $table->string('email')->nullable();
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
        Schema::dropIfExists('persons');
    }
}
