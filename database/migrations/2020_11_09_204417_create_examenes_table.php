<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Examenes', function (Blueprint $table) {
            $table->bigIncrements('IdExamen');
            $table->unsignedBigInteger('IdOrdenLaboratorio');
            $table->string('Descripcion');
            $table->string('Comentarios')->nullable();
            $table->dateTime('FechaCreacion',0)->useCurrent();

            $table->foreign('IdOrdenLaboratorio')->references('IdOrdenLaboratorio')->on('OrdenesLaboratorio')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('Examenes');
        Schema::enableForeignKeyConstraints();
    }
}
