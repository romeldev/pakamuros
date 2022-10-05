<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Models\Diagnostico;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\TransferenciaRecibirRequest;
use Modules\Emergencia\Http\Requests\TransferenciaRequest;
use Modules\Emergencia\Http\Resources\TransferenciaResource;

class TransferenciaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdAtencion' => 'required',
        ]);

        // $atencion = Atencion::find($request->IdAtencion);
        $data = EstanciaHospitalaria::where('IdAtencion', $request->IdAtencion )->with([
            'cama',
            'servicio',
            'diagnostico',
            'medicoOrdena.empleado',
            'medicoOrdenaOrigen.empleado',
        ])
        ->orderBy('FechaOcupacion', 'desc')
        ->orderBy('HoraOcupacion', 'desc')
        ->get();

        return TransferenciaResource::collection($data);
    }

    public function store(TransferenciaRequest $request)
    {
        // CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = Atencion::find($request->IdAtencion);
            $servicio = Servicio::find($request->IdServicio);

            // 1. Desocupar cama del servicio actual (si es que tiene)
            // Cama::where('IdPaciente', $atencion->IdPaciente)->update(['IdPaciente' => null]);

            $fechaHoraRecepcion = Carbon::parse($request->FechaHoraRecepcion);

            $ultimaEstancia = $atencion->estancias()->orderBy('Secuencia', 'desc')->first();

            // 2. Crear nueva estancia
            $estancia = new EstanciaHospitalaria();
            $estancia->IdAtencion = $request->IdAtencion;
            $estancia->IdServicio = $servicio->IdServicio;
            $estancia->idProducto = $servicio->IdProducto;
            $estancia->IdMedicoOrdena = $request->IdMedicoRecibe;
            $estancia->FechaOcupacion = $fechaHoraRecepcion->format('d-m-Y');
            $estancia->HoraOcupacion = $fechaHoraRecepcion->format('H:i');
            $estancia->IdCama = null;               // se asigna la cama cuando se recibe
            $estancia->Secuencia = $ultimaEstancia->Secuencia + 1;
            $estancia->FechaDesocupacion = null;    // se asigna la cama cuando se recibe
            $estancia->HoraDesocupacion = null;     // se asigna la cama cuando se recibe
            $estancia->IdUsuarioAuditoria = auth()->id();
            $estancia->DiasEstancia = null;

            $estancia->IdMedicoOrdenaOrigen = $request->IdMedicoOrdena;
            $estancia->IdDiagnostico = $request->IdDiagnostico;
            $estancia->LlegoAlServicio = 0;
            $estancia->save();
            $estancia->ocuparCama();

            // 3. Actualizar estancia anterior
            $ultimaEstancia->FechaDesocupacion = $estancia->FechaOcupacion;
            $ultimaEstancia->HoraDesocupacion = $estancia->HoraOcupacion;
            $ultimaEstancia->save();
            $ultimaEstancia->desocuparCama();

            // return new TransferenciaResource($estancia);

            DB::connection('sigh')->commit();
            return new TransferenciaResource($estancia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Request $request, $IdEstancia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estancia = EstanciaHospitalaria::find($IdEstancia);
            $atencion = $estancia->atencion;

            $estanciaAnterior = $atencion->estancias()->where('Secuencia', $estancia->Secuencia-1)->first();

            if($estanciaAnterior){
                $estanciaAnterior->FechaDesocupacion = null;
                $estanciaAnterior->HoraDesocupacion = null;
                $estanciaAnterior->save();
                $estanciaAnterior->ocuparCama();
            }

            $estancia->desocuparCama();
            $estancia->delete();

            // return response()->json([ 'deleted' => true ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => true ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }


    }

    public function recibir(TransferenciaRecibirRequest $request, $IdEstancia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estancia = EstanciaHospitalaria::find($IdEstancia);
            $estancia->IdCama = $request->IdCama;
            $estancia->LlegoAlServicio = true;
            $estancia->save();
            $estancia->ocuparCama();

            // return new TransferenciaResource($estancia);
            DB::connection('sigh')->commit();
            return new TransferenciaResource($estancia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
