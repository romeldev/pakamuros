<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\Services\ProcedureSIS;
use App\Services\SISFiliacionService;

use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\CamaMovimiento;
use App\SIGH\SIGHCommon\Episodio;
use App\SIGH\SIGHCommon\EpisodioDetalle;
use App\SIGH\SIGHCommon\Medico;
use App\SIGH\SIGHCommon\MedicoEspecialidad;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Receta;
use App\SIGH\SIGHCommon\RecetaDetalleView;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHCommon\SisFiliacion;
use App\SIGH\SIGHCommon\Tarifa;
use App\SIGH\SIGHMaster\CatalogoPaquete;
use App\SIGH\SIGHMaster\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;


class TestController extends Controller
{
    public function index(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            $paciente = Paciente::find(1);

            dd($paciente->toArray());
            // $episodio = Episodio::find([79155, 1]);
            // $episodio = Episodio::with('detalles.atencion')->where('idPaciente', 79155)->where('idEpisodio', 1)->first();
            // $episodio = Episodio::with('detalles.atencion')->find([79155, 1]);
            $detalle = EpisodioDetalle::with(['paciente', 'atencion.tipoServicio', 'episodio'])
            ->where('idPaciente', 79155)
            ->orderBy('idEpisodio', 'desc')
            ->get();

            $data = $detalle->map(function($detalle){
                return [
                    'IdEpisodio' => $detalle->idEpisodio,
                    'FechaApertura' => $detalle->episodio->FechaApertura,
                    'FechaCierre' => $detalle->episodio->FechaCierre,
                    'Servicio' => $detalle->atencion->servicioEgreso->Nombre,
                    'FechaIngreso' => $detalle->atencion->FechaIngreso,
                    'IdCuentaAtencion' => $detalle->atencion->IdCuentaAtencion,
                    'IdPaciente' => $detalle->idPaciente,
                    'IdAtencion' => $detalle->atencion->IdAtencion,
                    'IdTipoServicio' => $detalle->atencion->IdTipoServicio,
                    'TipoServicio' => $detalle->atencion->tipoServicio->Descripcion,
                ];
            });


            dd($data);

            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd($e->getMessage());
        }
    }

    public function consultarMedicamentosAdministrados()
    {
        $IdCuenta = 362050;
        $FechaVisita = now();

        $detalles = RecetaDetalleView::with(['receta.medico.empleado'])
        ->whereNotNull('CantidadDespachada')
        ->whereHas('receta', function($query) use($IdCuenta, $FechaVisita) {
            return $query->where('IdPuntoCarga', 5)
                ->whereDate('FechaReceta', '<', $FechaVisita)
                ->where('IdEstado', Receta::ESTADO_DESPACHO)
                ->where(function($query) use($IdCuenta) {
                    return $query->where('idCuentaAtencion', $IdCuenta)
                        ->whereNotNull('idDosisRecetada');
                })
                ;
        })
        ->get();
        dd($detalles->toArray());
    }

    public function generateCamasPorObservacion()
    {
        $servicios = Servicio::where([
            'IdTipoServicio' => 2,
            'EsObservacionEmergencia' => true,
        ])->get();

        // dd($servicios->pluck('Nombre')->toArray());

        $codes = range('A', 'Z');

        $dataCamas = [];
        foreach($servicios as $key => $servicio)
        {
            $numCamas = rand(3, 5);
            $code = $codes[$key];
            for ($i=1; $i <= $numCamas; $i++) {
                $num = substr('000'.$i, -3);
                $cama = Cama::create([
                    'Codigo' => $code.$num,
                    'IdServicioPropietario' => $servicio->IdServicio,
                    'IdServicioUbicacionActual' => $servicio->IdServicio,
                    'IdTiposCama' => 1,
                    'IdEstadoCama' => 1
                ]);

                $cama->movimientos()->save(new CamaMovimiento([
                    'idServicio' => $servicio->IdServicio,
                    'FechaIngreso' => now(),
                ]));
            }

        }
    }
    public function generateMedicosEpecialidad()
    {
        MedicoEspecialidad::query()->delete();

        $medicos = Medico::all();
        $especialidades = Especialidad::all();

        $especialidadMedicos = [];
        foreach($especialidades as $especialidad)
        {
            $numMedicos = $medicos->random(rand(1, 5));

            foreach($numMedicos as $medico) {
                $especialidadMedicos[] = [
                    'IdEspecialidad' => $especialidad->IdEspecialidad,
                    'IdMedico' => $medico->IdMedico,
                ];
            }
        }

        MedicoEspecialidad::insert($especialidadMedicos);
    }

    public function consultaSIS(Request $request)
    {
        $params = [
            'TipoDocumento' => 1,
            'NroDocumento' => '72918104',
            'Disa' => null,
            'TipoFormato' => null,
            'NroContrato' => null,
            'Correlativo' => null,
        ];

        $data = SISFiliacionService::consulta(1, $params);


        $IdError = $data['IdError']?? null;


        if($IdError==0){
            SisFiliacion::registraActualiza($data);
        }
    }
}
