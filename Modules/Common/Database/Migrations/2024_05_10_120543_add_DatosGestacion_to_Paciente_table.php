<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\SIGH\Models\Common\Atencion;

class AddDatosGestacionToPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->unsignedTinyInteger('IdCondicionMaterna')->nullable();
            $table->date('FechaUltimaMenstruacion')->nullable();
            $table->date('FechaProbableParto')->nullable();
        });
        $this->updateData();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->dropColumn('IdCondicionMaterna');
            $table->dropColumn('FechaUltimaMenstruacion');
            $table->dropColumn('FechaProbableParto');
        });
    }

    private function updateData()
    {
        $records = Atencion::whereHas('Cuenta', function ($query) {
            $query->where('IdEstado', '!=', 9);
        })->whereNotNull('FechaProbableParto')
            ->where('idCondicionMaterna', 1)
            ->whereRaw("GETDATE() <= DATEADD(day, 30, FechaProbableParto)")
            ->get();

        foreach ($records as $value) {
            $paciente = $value->paciente;
            $paciente->IdCondicionMaterna = $value->idCondicionMaterna;
            $paciente->EsGestante = $value->idCondicionMaterna == 1;
            $paciente->FechaProbableParto = $value->FechaProbableParto;
            //remove 7 to day, add 3 to month, remove 1 to year
            $UltimRegla = $value->FechaProbableParto;
            $UltimRegla->subDays(7);
            $UltimRegla->addMonths(3);
            $UltimRegla->subYears(1);
            $paciente->FechaUltimaMenstruacion = $UltimRegla;
            $paciente->save();
        }
    }
}
