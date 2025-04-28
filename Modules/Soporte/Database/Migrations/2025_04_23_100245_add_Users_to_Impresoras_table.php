<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddUsersToImpresorasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Impresoras', function (Blueprint $table) {
            $table->unsignedBigInteger('UsuarioRegistroId')->nullable();
            $table->unsignedBigInteger('UsuarioActualizoId')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Impresoras', function (Blueprint $table) {
            $table->dropColumn('UsuarioRegistroId');
            $table->dropColumn('UsuarioActualizoId');
        });
    }
}
