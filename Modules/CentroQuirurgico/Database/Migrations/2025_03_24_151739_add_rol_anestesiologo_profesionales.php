<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRolAnestesiologoProfesionales extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_anestesiologo_profesionales', function (Blueprint $table) {
          
            $table->string('Rol')->nullable();

          
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_anestesiologo_profesionales', function (Blueprint $table) {
            $table->dropColumn('Rol');
 
        });
    }
}
