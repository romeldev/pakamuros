<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\EstadoCuenta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\RecibirTransferenciaRequest;
use Modules\Enfermeria\Http\Resources\CamaResource;
use Modules\Enfermeria\Http\Resources\TransferenciasPendientesResource;

class GestionCamaController extends Controller
{
    public function index(Request $request)
    {
        $camas = Cama::query()
        ->with([
            // 'ServicioPropietario',
            // 'ServicioUbicacionActual',
            // 'TipoCama',
            // 'CondicionOcupacion',
            // 'EstadoCama',
            'Paciente',
        ])
        ->get();

        return CamaResource::collection($camas);
    }

    public function transferenciasPedientes(Request $request )
    {
        $estancias = Estancia::query()
        ->whereHas('Atencion', function($query){
            return $query->where('IdEstadoAtencion', EstadoAtencion::REGISTRADO)
            ;
        })
        ->whereHas('Atencion.Cuenta', function($query){
            return $query->where('IdEstado', EstadoCuenta::ABIERTO);
        })

        ->when($request->BuscarPor=='IdCuenta' && $request->BuscarTexto, function($query){
            return $query->whereHas('Atencion', function($query){
                return $query->where('IdAtencion', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($query){
            return $query->whereHas('Atencion.Paciente', function($query){
                return $query->where('NroHistoriaClinica', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query){
            return $query->whereHas('Atencion.Paciente', function($query){
                return $query->where('NroDocumento', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query){
            return $query->whereHas('Atencion.Paciente', function($query){
                $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre, Pacientes.SegundoNombre) like '%$ApellidosNombres%'");
            });
        })

        ->whereNull('IdCama')
        ->where('LLegoAlServicio', false)
        ->with([
            'Servicio',
            'MedicoEnvia.Empleado',
            'MedicoRecibe.Empleado',
            'Atencion.Paciente',
        ])
        ->orderBy('FechaOcupacion', 'desc')
        ->orderBy('HoraOcupacion', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return TransferenciasPendientesResource::collection($estancias);
    }

    public function recibirTransferencia(RecibirTransferenciaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = Atencion::find($request->IdAtencion);
            $estancia = Estancia::find($request->IdEstancia);

            // RECIBIR ESTANCIA
            $estancia->IdCama = $request->IdCama;
            $estancia->FechaHoraOcupacion = $request->FechaHoraRecepcion;
            $estancia->IdMedicoRecibe = $request->IdMedicoRecibe;
            $estancia->Recibido = true;
            $estancia->save();

            // NOTA: REUSAR METODO DE "OCUPAR" DE LA ESTANCIA MODELO

            // OCUPAR CAMA
            $cama = Cama::recibir($atencion->IdPaciente, $request->IdCama, $estancia->IdServicio);

            $primeraCama = $atencion->estancias()
                ->whereNotNull('IdCama')
                ->where('LlegoAlServicio', true)
                ->count()===1;

            if($primeraCama && $cama) {
                $atencion->IdCamaIngreso = $cama->IdCama;
                $atencion->save();
            }

            $data['message'] = 'Transferencia recibida correctamente';
            $data['cama'] = new CamaResource($cama);
            $data['estancia'] = $estancia;

            // return response()->json(['data' => $data]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

}
