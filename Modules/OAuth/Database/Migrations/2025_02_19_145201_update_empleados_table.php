<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateEmpleadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            if(!Schema::connection('sigh')->hasColumn('Empleados', 'remember_token')){
                $table->string('remember_token', 100)->nullable();
            }
            if(!Schema::connection('sigh')->hasColumn('Empleados', 'email_verified_at')){
                $table->timestamp('email_verified_at', 7)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            if(Schema::connection('sigh')->hasColumn('Empleados', 'remember_token')){
                $table->dropColumn('remember_token');
            }
            if(Schema::connection('sigh')->hasColumn('Empleados', 'email_verified_at')){
                $table->dropColumn('email_verified_at');
            }
        });
    }
}
