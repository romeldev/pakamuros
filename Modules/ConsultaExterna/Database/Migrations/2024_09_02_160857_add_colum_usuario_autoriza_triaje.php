<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumUsuarioAutorizaTriaje extends Migration
{

    public function up()
    {
        Schema::connection('sigh_ext')->table('atencionesCE', function (Blueprint $table) {
            if (!Schema::connection('sigh_ext')->hasColumn('atencionesCE', 'IdUsuarioAutoriza')) {
                $table->unsignedBigInteger("IdEmpleadoAutoriza")->nullable();
            }
            
        });
    }

    public function down()
    {
        Schema::connection('sigh_ext')->table('atencionesCE', function (Blueprint $table) {
            if (Schema::connection('sigh_ext')->hasColumn('atencionesCE', 'IdUsuarioAutoriza')) {
                $table->dropColumn('IdEmpleadoAutoriza');
            }
        });
    }
}
