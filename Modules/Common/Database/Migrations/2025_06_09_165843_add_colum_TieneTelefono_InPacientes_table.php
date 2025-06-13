<?php

use App\SIGH\Models\Common\Paciente;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumTieneTelefonoInPacientesTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->boolean('TieneTelefono')->default(true);
        });

        /*Paciente::whereNotNull('Telefono')->update([
            'TieneTelefono' => true
        ]);*/
    }


    public function down()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->dropColumn('TieneTelefono');
        });
    }
}
