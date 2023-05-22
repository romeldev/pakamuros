<?php

use App\Models\Authorization\TipoCargo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddConfidencialInExamsLaboratorio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->boolean('confidencial')->default(false);
        });
        TipoCargo::create([
            'Cargo' => 'Ver examenes confidenciales (Laboratorio)',
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->dropColumn('confidencial');
        });
        TipoCargo::where('Cargo', 'Ver examenes confidenciales (Laboratorio)')->delete();
    }
}
