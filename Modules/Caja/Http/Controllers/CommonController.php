<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Resources\PacienteResource;
use App\Models\Admision\TipoDocIdentidad;
use App\Models\Paciente;
use App\Models\Parametros;
use App\Models\TipoFinanciamiento;
use App\SIGH\Models\Caja\ComprobantePago;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Maestra\TipoNumeracionHistoria;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Almacen\Models\TipoDocumento;
use Modules\Caja\Http\Resources\CatalogoServiciosHosResources;
use Modules\Caja\Http\Resources\GestionResource;
use Modules\Caja\Http\Resources\FactOrdenBienResource;
use Modules\Caja\Http\Resources\FactOrdenSrvResource;
use Modules\Caja\Http\Resources\FarmPreventaResource;
use Modules\Caja\Http\Resources\RecetaResource;
use Modules\Caja\Http\Resources\SrvOrdenPagoResource;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaGestion;
use Modules\Caja\Models\CajaTurno;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Caja\Models\FactOrdenServicio;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Caja\Models\FarmPreVenta;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaCRUDApertura()
    {
        $data = [];
        $data['cajas'] = Caja::DisplaySelect();
        $data['turnos'] = CajaTurno::DisplaySelect();

        return $data;
    }

    private function getMetaCRUDComprobante()
    {
        $data = [];
        $data['tipos_nro_hc'] = TipoNumeracionHistoria::DisplaySelect();
        $data['tipos_operacion'] = [
            ['value' => 1, 'text' => 'NUEVO PAGO CON HC/CUENTA'],
            ['value' => 2, 'text' => 'PAGA ORDEN EXISTENTE (SERV/FARM)'],
            ['value' => 3, 'text' => 'ANULAR COMPROBANTE'],
            ['value' => 4, 'text' => 'PAGAR CUENTA TOTAL (SERV/FARM)'],
            ['value' => 5, 'text' => 'PAGOS ADMINIST/SERVICIOS INTEMEDIOS'],
        ];
        $data['puntos_carga'] = [
            ['value' => 1, 'text' => 'TODOS'],
            ['value' => 2, 'text' => 'LABORATORIO'],
            ['value' => 3, 'text' => 'RAYOS X'],
            ['value' => 4, 'text' => 'TOMOGRAFIA'],
            ['value' => 5, 'text' => 'ECOG.GENERAL'],
            ['value' => 6, 'text' => 'ECOG.OBSTETRICA'],
        ];
        $data['tipos_financiamientos'] = TipoFinanciamiento::where('GeneraPago', 1)->DisplaySelect();

        $data['tipos_documento'] = TipoDocIdentidad::DisplayCaja();
        $data['igv'] = Parametros::find(221)->ValorFloat;

        //$data['tipos_doc'] = TipoComprobante::DisplaySelect();

        return $data;
    }

    public function getCajaAperturada()
    {
        try {
            $idCajero         = auth()->user()->IdEmpleado;
            $cajaGestion      = CajaGestion::with('caja.documentos', 'turno')
                ->where('IdCajero', $idCajero)
                ->where('EstadoLote', 'A')
                ->orderBy('FechaApertura', 'desc')->first();
            if ($cajaGestion) {
                $cajaGestion = new GestionResource($cajaGestion);
                return response()->json($cajaGestion);
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function verificarComprobante(Request $request)
    {
        $serie = $request->serie;
        $numero = $request->numero;
        $comprobante = CajaComprobantePago::whereSerie($serie)->WhereNroDocumento($numero)->first();
        return response()->json($comprobante);
    }

    public function getRecetaPedientePago(Request $request)
    {
        //SOLO PARA RECETAS QUE NO SON DE FARMACIA
        $idReceta = $request->idReceta;
        $receta = Receta::with(['estado', 'puntoCarga', 'atencion.paciente', 'detalles'])->find($idReceta);
        if ($receta) {
            return response()->json(new RecetaResource($receta));
        } else {
            throw new \Exception("No se encontró la receta.");
        }
    }

    public function getOrdenesPendientesPago(Request $request)
    {
        $tipo = $request->tipo;
        $date_start = dateFormat($request->date_start);
        $date_end = dateFormat($request->date_end);
        $query = null;
        if ($tipo == 'F') {
            $query = FactOrdenBien::query();
        } else {
            $query =  FactOrdenServicio::query();
        }
        $query->with('paciente', 'puntoCarga')->pendientePago()
            ->whereBetween('FechaCreacion', [$date_start, $date_end])
            ->orderByDesc('FechaCreacion');
        isset($request->historiaClinica) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->historiaClinica);
        });
        isset($request->nroDocumento) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->nroDocumento);
        });

        if ($tipo == 'F') {
            return FactOrdenBienResource::collection($query->orderByDesc('idPreventa')->paginate());
        } else {
            $query->with('servicioPago.pagos', 'servicio');
            return FactOrdenSrvResource::collection($query->paginate());
        }
    }

    public function getOrdenPendientePagoByIdOrdenPago(Request $request)
    {
        $IdOrdenPago = $request->IdOrdenPago;
        //check if is farmacia
        $isFarm = str_contains($IdOrdenPago, 'F');
        if ($isFarm) {
            $query = FactOrdenBien::query();
        } else {
            $query =  FactOrdenServicio::query();
            $query->with('paciente', 'puntoCarga', 'servicioPago')->pendientePago()
                ->whereHas('servicioPago', function ($q) use ($IdOrdenPago) {
                    $q->where('idOrdenPago', $IdOrdenPago)
                        ->whereNull('idComprobantePago');
                });
            $record = $query->first();
            if ($record) {
                return response()->json(new FactOrdenSrvResource($record));
            } else {
                throw new \Exception("No se encontró la orden de pago.");
            }
        }
    }

    public function getFarmPreventaDetalle(Request $request)
    {
        $IdPreventa = $request->IdPreventa;
        $IdAlmacen = FarmPreVenta::find($IdPreventa)->idAlmacen;
        //detalles.bien
        $preventaDetalles = FarmPreVenta::with(['detalles' => function ($q) use ($IdAlmacen) {
            $q->with(['bien' => function ($qb) use ($IdAlmacen) {
                $qb->with(['saldos' => function ($qs) use ($IdAlmacen) {
                    $qs->Where('IdAlmacen', $IdAlmacen);
                }]);
            }]);
        }])->find($IdPreventa);
        return response()->json(new FarmPreventaResource($preventaDetalles));
    }

    public function getSrvOrdenPagoDetalle(Request $request)
    {
        $IdOrdenPago = $request->IdOrdenPago;
        $record = FactOrdenServicioPago::with('pagos.servicio')->find($IdOrdenPago);
        return response()->json(new SrvOrdenPagoResource($record));
    }

    public function getPaciente(Request $request)
    {
        $query = Paciente::with('TipoSexo', 'TipoOcupacion', 'PaisProcedencia', 'PaisNacimiento');
        isset($request->NroHistoriaClinica) && $query->where('NroHistoriaClinica', $request->NroHistoriaClinica);
        isset($request->NroDocumento) && $query->where('NroDocumento', $request->NroDocumento);
        $paciente = $query->first();
        if (!$paciente) {
            throw new \Exception("No se encontró el paciente.");
        }
        return response()->json(new PacienteResource($paciente));
    }

    public function getCatalogoServicios(Request $request)
    {
        $query = CatalogoServicioHosp::with('producto')->where('Activo', 1)
            ->whereHas('producto', function ($q) {
                $q->where('idEstado', 1);
            })
            ->whereHas('tipoFinanciamiento', function ($q) {
                $q->where('GeneraPago', 1);
            });
        isset($request->Codigo) && $query->whereHas('producto', function ($q) use ($request) {
            $q->where('Codigo', $request->codigo);
        });
        isset($request->Descripcion) && $query->whereHas('producto', function ($q) use ($request) {
            $q->where('Nombre', 'like', '%' . $request->Descripcion . '%');
        });
        return response()->json(CatalogoServiciosHosResources::collection($query->get()));
    }
}
