<?php

use App\SIGH\Models\Common\Paciente;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumDxInCorteCamaDetalleTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->json('Dx')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->dropColumn('Dx');
        });
    }
}
