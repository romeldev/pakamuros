<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use App\Events\AdmisionRegistrada;
use App\Events\GenericEvent;
use App\Services\Jasper;
use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Negocios\AtencionAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AdmisionBuscarCuentaOrigenRequest;
use Modules\Emergencia\Http\Requests\AdmisionBuscarTriajeIngresoRequest;
use Modules\Emergencia\Http\Requests\AdmisionRequest;
use Modules\Emergencia\Http\Resources\AdmisionBuscarTriajeResource;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Modules\Emergencia\Models\Admision;
use Modules\Emergencia\Models\Triaje;

class AdmisionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'ServicioEgreso',
            'FuenteFinanciamiento',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'Estado',
            'Fua',
            'EstanciaActual.Servicio',
        ])
        // ->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION]) //emergencia

        ->when($request->IdTipoServicio, function($query) use($request) {
            $query->where('IdTipoServicio', $request->IdTipoServicio);
        }, function($query){
            $query->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION]);
        })

        ->where('EsPacienteExterno', '<>', 1)
        ->when($request->TipoFecha=='Ingreso' && $request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        })
        ->when($request->TipoFecha=='Egreso' && $request->Fecha, function($query) use($request){
            return $query->whereDate('FechaEgreso', $request->Fecha);
        })
        ->when($request->IdServicio, function($query) use($request){
            return $query->where('IdServicioEgreso', $request->IdServicio);
        })
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query){
            return $query->where('IdCuentaAtencion', request()->BuscarTexto);
        })
        ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query){
            return $query->whereHas('Paciente', function($query){
                return $query->where('NroDocumento', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function($query){
            return $query->whereHas('Paciente', function($query){
                return $query->where('NroHistoriaClinica', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query){
            return $query->whereHas('Paciente', function($query){
                $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        })
        ;

        $data = $query->orderBy('FechaIngreso', 'desc')

        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10)
        // ->get()
        ;

        return AtencionResource::collection($data);
    }

    public function store(AdmisionRequest $request)
    {
        Procedure::HomologarIdCuentaAtencion();
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = new AtencionAdmin();
            $atencion->saveData($request);
            $estancia = $atencion->EstanciaActual;

            $payload =  [
                'IdAtencion' => $atencion->IdAtencion,
                'IdCuenta' => $atencion->IdCuenta,
                'IdIngreso' => $atencion->TriajeIngreso->IdIngreso,
                'IdTriaje' => $atencion->TriajeIngreso->IdTriaje,
                'Mensaje' => 'Nueva admisión ('.$atencion->IdCuenta.') de emergencia para el triaje ('.$atencion->TriajeIngreso->IdTriaje.')',

                'IdEstanciaActual' => $estancia->IdEstancia,
                'IdServicioActual' => $estancia->IdServicio,
                'Recibido' => $estancia->Recibido,
                'ServicioActual' => $estancia->Servicio->Nombre,
                'IdMedicoRecibe' => $estancia->IdMedicoRecibe,
                'MedicoRecibe' => $estancia->MedicoRecibe->Empleado->ApellidosNombres,
            ];
            GenericEvent::dispatch('auth', 'emergencia-nueva-admision', $payload);
            Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $atencion->IdAtencion, 'Atenciones', deviceName(), collect($atencion->load('AtencionDiagnosticosIngreso')->toArray())->except(['paciente'])->toArray() );
            event(new AdmisionRegistrada($atencion->IdAtencion));

            // return new AtencionResource($atencion);
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AdmisionRequest $request, AtencionAdmin $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveData($request);
            // $atencion->updateData($request);
            // return new AtencionResource($atencion);
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $atencion->IdAtencion, 'Atenciones', deviceName(), collect($atencion->load('AtencionDiagnosticosIngreso')->toArray())->except(['paciente'])->toArray());
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Atencion $atencion)
    {
        $atencion->load([
            'DiagnosticosIngreso.Orden',
            'DiagnosticosIngreso.Tipo',
            'DiagnosticosIngreso.Diagnostico',
        ]);

        $data = new AtencionFormResource($atencion);
        return $data;
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }

    public function bill(Atencion $atencion)
    {
        $data['atencion'] = $atencion;
        $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
        $view = view('emergencia::tickets.bill', compact('atencion','usuarioImprime'));
        // return $view;

        $factor = 2.845;
        $customPaper = [ 0, 0, 80*$factor, 140*$factor ];

        $pdf = \App::make('dompdf.wrapper');
        $pdf->setPaper($customPaper);
        $pdf->loadHTML($view);
        return $pdf->stream();
    }

    public function verificarHospitalizado(Request $request)
    {
        $data = AtencionAdmin::BuscaSiEstaHospitalizado($request->IdPaciente, 2);
        return response()->json($data);
    }

    public function cerrarCuenta(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // 1. Verificamos que la cuenta este abierta
            $cuenta = $atencion->cuenta;

            $estadosCta = [
                4,  //Pagado
                5,  //Cerrado
                9,  //Anulado
                11, //Pendiente pago seguros
                13, //Cerrado Automatico
                14  //Con Alta Adm,deuda y  Garante
            ];

            if( in_array($cuenta->IdEstado, $estadosCta)===false) {
                AtencionAdmin::CerrarCuenta($cuenta->IdCuentaAtencion);
                $data = [
                    'status' => true,
                    'message' => 'Cuenta cerrada'
                ];
            }else {
                $data = [
                    'status' => false,
                    'message' => 'No se puede cerrar la cuenta con estado "'. $cuenta->estado->Descripcion.'"',
                ];
            }

            // return response()->json(['data' => $data]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function historiaOld(Request $request, Atencion $atencion)
    {
        $jasper = new Jasper();
        try
        {
            // $atencion = Atencion::where('IdCuentaAtencion', '390536')->first();
            $params = [
                'ID_ATENCION' => $atencion->IdAtencion,
                'SUBREPORT_DIR' => base_path("resources/jasper/emergencia/")
            ];

            $input = base_path("resources/jasper/emergencia/HistoriaClinicaEmergencia.jasper");

            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => Jasper::conn('sigh'),
            ];

            $file = $jasper->generate($input, $options);
            $prettyNameFile =  "HCEmergencia_".date("d.m.Y_H:i:s").".pdf";
            return response()->file($file, ['Content-Disposition' => 'inline; filename="'.$prettyNameFile.'"'])->deleteFileAfterSend(true);
        }
        catch (\Exception $e){
            // throw new \Exception("Ha ocurrido un error: ".$e->getMessage());
            throw new \Exception("Ha ocurrido un error: ".$jasper->output());
        }
    }

    public function historia(Request $request, Atencion $atencion)
    {
        $viewHeader = view('emergencia::reports.common.header')->render();
        // return $viewHeader;

        $view = view('emergencia::reports.historia.index', compact('atencion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function buscarTriajeIngreso(AdmisionBuscarTriajeIngresoRequest $request)
    {
        $admision = Admision::buildFromTriajeIngreso($request->IdTriaje);
        return new AtencionFormResource($admision);
    }

    public function buscarCuentaOrigen(AdmisionBuscarCuentaOrigenRequest $request)
    {
        $admision = Admision::buildFromCuentaOrigen($request->IdCuenta);
        return new AtencionFormResource($admision);

    }

    public function validarUnicoIngreso(Request $request){
        if(!$request->IdPaciente){ // viene de emergencia ingreso
            $paciente = Paciente::where('IdDocIdentidad',$request->IdDocIdentidad)
                        ->where('NroDocumento', $request->NroDocumento)
                        ->select('IdPaciente')
                        ->first();
            if(!$paciente) return response()->json(['exist'=> false, 'data' => null]);
            $request['IdPaciente'] = $paciente->IdPaciente;
            $request['IdTipoServicio'] = TipoServicio::CONSULTORIOS_EMERGENCIA;
        }
        $atencion = Atencion::with(['Cuenta'])
                                ->where('IdPaciente', $request->IdPaciente)
                                ->where('IdTipoServicio', $request->IdTipoServicio)
                                ->whereDate('FechaIngreso', now()->format('Y-m-d'))
                                ->orderBy('FechaIngreso', 'desc')
                                ->select('IdAtencion','IdCuentaAtencion')
                                ->first();
        if($atencion) return response()->json(['exist'=> true, 'data' => $atencion]);
        else return response()->json(['exist'=> false, 'data' => null]);

    }
}
