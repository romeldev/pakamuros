<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHNegocios\AtencionAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AtencionRequest;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\AdmisionConsultaTriajeRequest;
use Modules\Emergencia\Http\Resources\TriajeResource;
use Modules\Emergencia\Models\Triaje;

// use Barryvdh\DomPDF\Facade\Pdf;

class AdmisionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioEgreso',
            'Paciente.tipoNumeracion',
            'estancias'
        ])
        ->where('IdTipoServicio', [2, 4]) //emergencia
        ->where('EsPacienteExterno', '<>', 1);

        if($Fecha = $request->Fecha){
            $query->whereDate('FechaIngreso', $Fecha);
        }

        if($IdServicio = $request->IdServicio){
            $query->where('IdServicioEgreso', $IdServicio);
        }
        if($NroCuenta = $request->NroCuenta){
            $query->where('IdCuentaAtencion', $NroCuenta);
        }

        if($NroDocumento = $request->NroDocumento){
            $query->whereHas('paciente', function($query) use($NroDocumento){
                return $query->where([
                    'IdDocIdentidad' => 1,
                    'NroDocumento' => $NroDocumento,
                ]);
            });
        }

        if($NroHistoriaClinica = $request->NroHistoriaClinica){
            $query->whereHas('paciente', function($query) use($NroHistoriaClinica){
                return $query->where([
                    'NroHistoriaClinica' => $NroHistoriaClinica,
                ]);
            });
        }

        if($ApellidosNombres = $request->ApellidosNombres){
            $ApellidosNombres = str_replace(" ", "", $ApellidosNombres);
            $query->whereHas('paciente', function($query) use($ApellidosNombres){
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        }

        $itemsPerPage = $request->itemsPerPage?? -1;

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($itemsPerPage);

        return AtencionResource::collection($data);
    }

    public function store(AtencionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = new AtencionAdmin();
            $atencion->saveData($request);
            // return new AtencionResource($atencion);
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionRequest $request, AtencionAdmin $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveData($request);
            return new AtencionResource($atencion);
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

    public function historia(Atencion $atencion)
    {
        $data['atencion'] = $atencion;
        $view = view('emergencia::reports.historia.index', compact('atencion'));
        return $view;

        $factor = 2.845;
        $customPaper = [ 0, 0, 80*$factor, 140*$factor ];

        $pdf = \App::make('dompdf.wrapper');
        $pdf->setPaper($customPaper);
        $pdf->loadHTML($view);
        return $pdf->stream();
    }

    public function consultaTriaje(AdmisionConsultaTriajeRequest $request)
    {
        $triaje = Triaje::where([
            'id' => $request->IdTriajeIngreso,
            'Tipo' => Triaje::TIPO_PREADMIN,
            'IdTipoServicio' => Triaje::TIPO_SERVICIO_EM,
        ])->first();

        return new TriajeResource($triaje);
    }

    public function verificarHospitalizado(Request $request)
    {
        $data = AtencionAdmin::BuscaSiEstaHospitalizado($request->IdPaciente, 2);


        return response()->json($data);
    }

    public function cerrarCuenta(Request $request, $IdAtencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            if($atencion = Atencion::find($IdAtencion)) {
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
            }else {
                $data = [
                    'status' => false,
                    'message' => 'La atencion no existe',
                ];
            }

            return response()->json(['data' => $data]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
