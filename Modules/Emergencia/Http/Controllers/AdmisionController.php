<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Events\GenericEvent;
use App\Services\Jasper;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Negocios\AtencionAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AdmisionConsultaTriajeRequest;
use Modules\Emergencia\Http\Requests\AdmisionRequest;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Modules\Emergencia\Http\Resources\TriajeShowResource;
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
        ])
        ->where('IdTipoServicio', [2, 4]) //emergencia
        ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        $query->when($request->IdServicio, function($query) use($request){
            return $query->where('IdServicioEgreso', $request->IdServicio);
        });

        $query->when($request->NroCuenta, function($query) use($request){
            return $query->where('IdCuentaAtencion', $request->NroCuenta);
        });

        $query->when($request->NroDocumento, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroDocumento', $request->NroDocumento);
            });
        });

        $query->when($request->NroHistoriaClinica, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroHistoriaClinica', $request->NroHistoriaClinica);
            });
        });

        $query->when($request->ApellidosNombres, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                $ApellidosNombres = str_replace(" ", "", $request->ApellidosNombres);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return AtencionResource::collection($data);
    }

    public function store(AdmisionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = new AtencionAdmin();
            $atencion->saveData($request);

            $payload =  [
                'IdAtencion' => $atencion->IdAtencion,
                'IdCuenta' => $atencion->IdCuenta,
                'IdIngreso' => $atencion->triajeIngreso->IdIngreso,
                'IdTriaje' => $atencion->triajeIngreso->IdTriaje,
                'Mensaje' => 'Nueva admisión ('.$atencion->IdCuenta.') de emergencia para el triaje ('.$atencion->triajeIngreso->IdTriaje.')',
            ];
            GenericEvent::dispatch('auth', 'emergencia-nueva-admision', $payload);
            // return new AtencionResource($atencion);
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            DB::connection('sigh')->select("EXEC HGJ_HOMOLOGAR_ID_CUENTA_ATENCION");
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AdmisionRequest $request, AtencionAdmin $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->updateData($request);
            // return new AtencionResource($atencion);
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Atencion $atencion)
    {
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
        $view = view('emergencia::tickets.bill', compact('atencion'));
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

    public function historia2(Request $request, Atencion $atencion)
    {
        $viewHeader = view('emergencia::reports.common.header')->render();
        // return $viewHeader;

        $view = view('emergencia::reports.historia.index2', compact('atencion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

}
