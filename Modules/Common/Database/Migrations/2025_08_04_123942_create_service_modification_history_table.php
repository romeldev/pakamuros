<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServiceModificationHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('service_modification_history', function (Blueprint $table) {
        //     $table->id();

        //     $table->timestamps();
        // });
        Schema::connection('sigh')->create('LogAutorizaCatalogoServicio', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('IdUsuario');//Id del usuario que realiza el cambio
            $table->unsignedBigInteger('IdUsuarioAutoriza')->nullable(); // Id del usuario que autoriza el cambio
            $table->unsignedBigInteger('IdCatalogoServicio')->nullable();
            $table->string('action');
            $table->timestamp('changed_at')->useCurrent(); //hora y fecha del cambio
            $table->text('Comentario')->nullable();

            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('LogAutorizaCatalogoServicio');
    }
}
