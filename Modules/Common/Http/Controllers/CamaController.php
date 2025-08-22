<?php

namespace Modules\Common\Http\Controllers;

use App\Events\GenericEvent;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\CamaMovimiento;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\EstanciaActual;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\DesocuparCamaRequest;
use Modules\Common\Http\Requests\SaveRecibirEstanciaRequest;
use Modules\Common\Http\Resources\CamaRecibirEstancia;
use Modules\Common\Http\Resources\CamaResource;
use Modules\Common\Models\CamasDetalleHistorico;

class CamaController extends Controller
{
    public function index(Request $request)
    {
        $data = Cama::with([
            'Paciente',
            'EstadoCama',
            'TIpoCama',
            'Atencion',
            'Atencion.UltimaEstancia',
        ])
        ->where('Estado', '=', 1)
        ->when($request->IdTipoServicio, function($q, $value) {
            $q->whereHas('ServicioUbicacionActual', function($q) use ($value) {
            //$q->whereHas('ServicioPropietario', function($q) use ($value) {
                $q->where('IdTipoServicio', $value);
            });
        })
        ->when($request->IdServicio, function($q, $value) {
            //$q->where('IdServicioPropietario', $value);
            $q->where('IdServicioUbicacionActual', $value);
        })
        ->when($request->BuscarPor=='Cama' && $request->BuscarTexto, function($q) use ($request) {
            $q->where('Codigo', $request->BuscarTexto);
        })
        ->when($request->BuscarPor=='Historia' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Paciente', function($q) use ($request) {
                $q->where('NroDocumento', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='Cuenta' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion', function($q) use ($request) {
                $q->where('IdCuentaAtencion', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='Apellidos' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Paciente', function($q) use ($request) {
                $text = str_replace(" ", "", $request->BuscarTexto);
                return $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$text%'");
            });
        })

        ->get();

        return CamaResource::collection($data);
    }

    public function ocupar(Cama $cama)
    {
        dd('ocupar capa....');
    }

    public function desocupar(Cama $cama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cama->IdEstadoCama = Cama::ESTADO_DISPONIBLE;
            $cama->IdPaciente = null;
            $cama->IdEstancia = null;
            $cama->IdAtencion = null;
            $cama->ConOxigeno = null;  // Resetear oxígeno al desocupar
            $cama->ConVentilador = null; // Resetear ventilador al desocupar
            $cama->IdCamasConOxigeno = null; // Resetear tipo oxígeno al desocupar
            $cama->IdCamasConVentilador = null; // Resetear tipo ventilador al desocupar
            $cama->EquipoMulti = null;  // Resetear EquipoMulti al desocupar
            $cama->MonitorFetal = null;  // Resetear MonitorFetal al desocupar
            $cama->BombaInfusion = null;  // Resetear BombaInfusion al desocupar

            //REGRESAR A SU SERVICIO DE ORIGEN
            if($cama->IdServicioUbicacionActual != $cama->IdServicioPropietario) {

                $horaActualizacion = Carbon::now()->toIso8601String();

                $movimientoAnterior = $cama->movimientos->first();
                if($movimientoAnterior) {
                    DB::update("
                        UPDATE sigh.dbo.camasMovimientos 
                        SET FechaSalida = CONVERT(DATETIME2, ?) 
                        WHERE idMovimiento = ?
                    ", [$horaActualizacion, $movimientoAnterior->idMovimiento]);
                }

                DB::table('sigh.dbo.camasMovimientos')->insert([
                    "idCama" => $cama->IdCama,
                    "idServicio" => $cama->IdServicioPropietario,
                    "FechaIngreso" => DB::raw("CONVERT(DATETIME2, '".Carbon::now()->format('Y-m-d H:i:s.v')."')"),
                    "FechaSalida" => null
                ]);

                $cama->IdServicioUbicacionActual = $cama->IdServicioPropietario;
            }
            //GUARDAR DESOCUPAR CAMA
            $cama->save();
            $data = new CamaResource($cama);
            GenericEvent::dispatch('auth', 'cama-desocupar', $data);
            // return new CamaResource($data);
            DB::connection('sigh')->commit();
            return new CamaResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function recibirEstancias(Request $request)
    {
        $data = EstanciaActual::query()
        ->whereHas('Atencion', function($q) {
            $q->where('IdEstadoAtencion', '<>', EstadoAtencion::ANULADO)
                ->whereNull('FechaEgreso')
                ->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::HOSPITALIZACION]);
        })
        ->with([
            'Atencion.Paciente'
        ])
        ->when($request->IdAtencion, function($q, $value) {
            $q->where('IdAtencion', $value);
        })
        ->when($request->CambiarCama=="0", function($q, $value) {
            $q->whereNull('IdCama');
        }, function($q) {
            $q->whereNotNull('IdCama');
        })
        ->when($request->IdTipoServicio, function($q, $value) {
            $q->whereHas('Servicio', function($q) use ($value) {
                $q->where('IdTipoServicio', $value);
            });
        })
        ->when($request->IdServicio, function($q, $value) {
            $q->where('IdServicio', $value);
        })
        ->when($request->BuscarPor=='Cuenta' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion', function($q) use ($request) {
                $q->where('IdCuentaAtencion', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='Historia' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion.Paciente', function($q) use ($request) {
                $q->where('NroDocumento', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='Apellidos' && $request->BuscarTexto, function($q) use ($request) {
            $q->whereHas('Atencion.Paciente', function($q) use ($request) {
                $text = str_replace(" ", "", $request->BuscarTexto);
                return $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$text%'");
            });
        })
        ->orderBy('FechaRegistro', 'desc')
        ->paginate(10);

        return CamaRecibirEstancia::collection($data);
    }

    public function saveRecibirEstancias(SaveRecibirEstanciaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estancia = Estancia::find($request->IdEstancia);
            // Desocupar al paciente de todas las camas en las que se encuentre
            $camas = Cama::where('IdPaciente', $estancia->Atencion->IdPaciente)->get();
            foreach($camas as $cama) {
                $cama->IdEstadoCama = Cama::ESTADO_DISPONIBLE;
                $cama->IdPaciente = null;
                $cama->IdEstancia = null;
                $cama->IdAtencion = null;
                $cama->ConOxigeno = false;  // Resetear oxígeno al desocupar
                $cama->ConVentilador = false; // Resetear ventilador al desocupar
                $cama->IdCamasConOxigeno = null; // Resetear tipo oxígeno al desocupar
                $cama->IdCamasConVentilador = null; // Resetear tipo ventilador al desocupar
                $cama->EquipoMulti = false;  // Resetear EquipoMulti al desocupar
                $cama->MonitorFetal = false;  // Resetear MonitorFetal al desocupar
                $cama->BombaInfusion = false;  // Resetear BombaInfusion al desocupar
                $cama->save();
                GenericEvent::dispatch('auth', 'cama-desocupar', new CamaResource($cama));
            }

            // Ocupar la cama seleccionada
            $cama = Cama::find($request->IdCama);
            $camaBefore = $cama->toArray(); // Datos antes del cambio (para auditoría)
            $cama->IdEstadoCama = Cama::ESTADO_OCUPADA;
            $cama->IdPaciente = $estancia->Atencion->IdPaciente;
            $cama->IdEstancia = $estancia->IdEstancia;
            $cama->IdAtencion = $estancia->IdAtencion;
            $cama->ConOxigeno = $request->ConOxigeno ?? false;      // Nuevo campo
            $cama->ConVentilador = $request->ConVentilador ?? false; // Nuevo campo
            $cama->IdCamasConOxigeno = $request->IdCamasConOxigeno ?? null;      // Nuevo campo
            $cama->IdCamasConVentilador = $request->IdCamasConVentilador ?? null; // Nuevo campo
            $cama->EquipoMulti = $request->EquipoMulti ?? false; 
            $cama->MonitorFetal = $request->MonitorFetal ?? false; 
            $cama->BombaInfusion = $request->BombaInfusion ?? false; 
            // dd($cama);
            $cama->save();
                    // Auditoría: Ocupar cama
                Auditoria::Agregar(
                    auth()->id(),
                    Auditoria::MODIFICAR,
                    $cama->IdCama,
                    $cama->getTable(),
                    deviceName(),
                    $cama->toArray(),
                    $camaBefore // Datos anteriores
                );
            GenericEvent::dispatch('auth', 'cama-ocupar', new CamaResource($cama));

            // Actualizar la estancia actual
            $estancia->IdCama = $cama->IdCama;
            $estancia->save();
            // Guardar en CamasDetalleHistorico solo si hay configuración de oxígeno o ventilador
            // if ($request->ConOxigeno || $request->ConVentilador) {
                $detalle = new CamasDetalleHistorico();
                $detalle->saveData([
                    'IdCamasConOxigeno' => $request->IdCamasConOxigeno,
                    'IdCamasConVentilador' => $request->IdCamasConVentilador,
                    'IdEstanciaHospitalaria' => $request->IdEstancia, // Aquí mapeamos IdEstancia a IdEstanciaHospitalaria
                    'ConOxigeno' => $request->ConOxigeno,
                    'ConVentilador' => $request->ConVentilador,
                    'EquipoMulti' => $request->EquipoMulti,
                    'MonitorFetal' => $request->MonitorFetal,
                    'BombaInfusion' => $request->BombaInfusion,
                    'IdCama' => $request->IdCama,
                    'IdAtencion' => $estancia->IdAtencion,
                ]);
            // }
            // return new CamaResource($cama);
            DB::connection('sigh')->commit();
            return new CamaResource($cama);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
