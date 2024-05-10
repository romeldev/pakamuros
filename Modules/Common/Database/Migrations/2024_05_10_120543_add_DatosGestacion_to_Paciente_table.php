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
            $table->unsignedTinyInteger('EdadGestacionalSemanas')->nullable();
            $table->unsignedTinyInteger('EdadGestacionalDias')->nullable();
            $table->date('FechaUltimaMenstruacion')->nullable();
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
            $table->dropColumn('EdadGestacionalSemanas');
            $table->dropColumn('EdadGestacionalDias');
            $table->dropColumn('FechaUltimaMenstruacion');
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
            $paciente->EdadGestacionalSemanas = $value->EdadGestacionalSemanas;
            $paciente->EdadGestacionalDias = $value->EdadGestacionalDias ?? 0;
            $paciente->EsGestante = $value->idCondicionMaterna == 1;
            //remove 7 to day, add 3 to month, remove 1 to year
            $UltimRegla = $value->FechaProbableParto;
            $UltimRegla->subDays(7);
            $UltimRegla->addDays($paciente->EdadGestacionalDias);
            $UltimRegla->addMonths(3);
            $UltimRegla->subYears(1);
            $paciente->FechaUltimaMenstruacion = $UltimRegla;
            $paciente->save();
            $cuentas[] = $value->IdCuentaAtencion;
        }
    }
}
