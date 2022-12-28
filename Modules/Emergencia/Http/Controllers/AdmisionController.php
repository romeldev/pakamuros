<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Jasper;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Negocios\AtencionAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AdmisionConsultaTriajeRequest;
use Modules\Emergencia\Http\Requests\AtencionRequest;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Modules\Emergencia\Http\Resources\TriajeShowResource;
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
            'estancias.servicio',
            'cuenta',
            'cuenta.UsuarioCrea',
            'cuenta.UsuarioModifica',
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

    public function historiaOld(Atencion $atencion)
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
        $triaje = Triaje::whereIn('TipoAtencion', [Triaje::TA_CONSULTA_RAPIDA, Triaje::TA_DERIVACION_SERVICIO])
            ->where([
                'Tipo' => Triaje::TIPO_PREADMIN,
                'IdTipoServicio' => Triaje::TIPO_SERVICIO_EM,
                'IdTriaje' => $request->IdTriaje,
            ])->first();

        return new TriajeShowResource($triaje);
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


    public function historia(Request $request, Atencion $atencion)
    {
        $jasper = new Jasper();
        try
        {
            $atencion = Atencion::where('IdCuentaAtencion', '390536')->first();
            $params = [
              //  'ATENCION' => $atencion->toJson(),
                'ID_ATENCION' => $atencion->IdAtencion,
                // 'ID_CUENTA' => $atencion->IdCuenta,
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

}
