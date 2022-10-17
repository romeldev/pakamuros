<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\Services\ProcedureSIS;
use App\Services\SISFiliacionService;
use App\SIGH\SIGHCommon\Autogenerado;
use App\SIGH\SIGHCommon\Departamento;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\CamaMovimiento;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
use App\SIGH\SIGHCommon\FarmSaldo;
use App\SIGH\SIGHCommon\GeneradorNroHistoriaClinica;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\PacienteDatosAdd;
use App\SIGH\SIGHCommon\HistoriaClinica;
use App\SIGH\SIGHCommon\Medico;
use App\SIGH\SIGHCommon\MedicoEspecialidad;
use App\SIGH\SIGHCommon\Receta;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHCommon\SisFiliacion;
use App\SIGH\SIGHCommon\Ubigeo;
use App\SIGH\SIGHGalen\AdmisionEmergenciaAgregar;
use App\SIGH\SIGHMaster\CatalogoPaquete;
use App\SIGH\SIGHMaster\CatalogoServicioHosp;
use App\SIGH\SIGHMaster\Especialidad;
use App\SIGH\SIGHMaster\Idioma;
use App\SIGH\SIGHMaster\Procedencia;
use App\SIGH\SIGHNegocios\ReglasAdminision;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use App\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use sghTipoEstados;
use sghTipoServicio;

use Illuminate\Support\Facades\Http;
use Modules\Emergencia\Models\Triaje;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $data = Triaje::all();
        Triaje::create([
            'motivo_consulta',
            'tiempo_enfermedad',
            'relato',
            'antecedentes',
            'ef_general',
            'ef_respiratorio',
            'ef_ardiovascular',
            'ef_abdomen',
            'ef_neurologico',
            'ef_genitorurinario',
            'ef_locomotor',
            'ef_otros',
            'evolucion',

            'tipo_servicio_id',
            'paciente_id',
            'medico_id',
        ]);
        dd($data);
    }

    public function getAtencionFull()
    {
        // $IdCuenta = '328614'; // ROMEL
        $IdCuenta = '328615'; // MARUJA
        // $IdCuenta = '328616'; // LIAM

        $atencion = Atencion::where('IdCuentaAtencion', $IdCuenta)
        ->with([
            'cuenta',
            'paciente',
            'estancias.cama',
            'atencionEmergencia',
            'datosAdicionales',
            'historiaSolicitada',
            'diagnosticos',
            'ordenesServicios.pago.factPagos',
            'ordenesServicios.despachos',
            'ordenesServicios.factFinanciamientos',
        ])
        ->first();
        dd($atencion->toArray());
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
