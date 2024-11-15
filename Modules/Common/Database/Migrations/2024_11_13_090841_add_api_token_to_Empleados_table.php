<?php

use App\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AddApiTokenToEmpleadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->string('api_token', 80)
            ->after('password')
            ->nullable();
        });
        $empleados = User::get();
        foreach ($empleados as $empleado) {
            $empleado->api_token = Str::random(60);
            $empleado->save();
        }
        //change to unique
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->string('api_token', 80)
            ->unique()
            ->change();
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
            $table->dropUnique('empleados_api_token_unique');
            $table->dropColumn('api_token');
        });
    }
}
