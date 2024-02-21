<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Resources\PacienteResource;
use App\Models\Admision\TipoDocIdentidad;
use App\Models\Paciente;
use App\Models\Parametros;
use App\Models\TipoFinanciamiento;
use App\Services\ServicePersonData;
use App\Services\WsReniecMQ;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Maestra\TipoNumeracionHistoria;
use App\User;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Caja\Http\Resources\AtencionConsumoResource;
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
use Modules\Caja\Models\FactIdenDoc;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Caja\Models\FactOrdenServicio;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Farmacia\Models\FarmPreVenta;
use Modules\Caja\Models\Person;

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
            ['value' => 1, 'text' => '(F3) NUEVO PAGO CON HC/CUENTA'],
            ['value' => 2, 'text' => '(F4) PAGA ORDEN EXISTENTE (SERV/FARM)'],
            //['value' => 3, 'text' => 'ANULAR COMPROBANTE'],
            //['value' => 4, 'text' => 'PAGAR CUENTA TOTAL (SERV/FARM)'],
            ['value' => 5, 'text' => '(F7) PAGOS ADMINIST/SERVICIOS INTEMEDIOS'],
        ];
        $data['puntos_carga'] = [
            ['value' => 0, 'text' => 'TODOS'],
            ['value' => 2, 'text' => 'LABORATORIO'],
            ['value' => 21, 'text' => 'RAYOS X'],
            ['value' => 22, 'text' => 'TOMOGRAFIA'],
            ['value' => 20, 'text' => 'ECOG.GENERAL'],
            ['value' => 23, 'text' => 'ECOG.OBSTETRICA'],
        ];
        $data['tipos_financiamientos'] = TipoFinanciamiento::where('GeneraPago', 1)->DisplaySelect();

        $data['tipos_documento'] = FactIdenDoc::DisplaySelect();
        $data['igv'] = Parametros::find(221)->ValorFloat;
        $data['serv_social'] = User::Activo()->whereHas('lugaresTrabajoPivot', function ($q) {
            $q->where('idLaboraArea', 4)->where('idLaboraSubArea', 9);
        })->DisplaySelect();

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
        $IdCaja = $request->IdCaja;
        $IdTipoComprobante = $request->IdTipoComprobante;
        $query = CajaComprobantePago::whereSerie($serie)->WhereNroDocumento($numero);
        isset($IdCaja) && $query->where('idCaja', $IdCaja);
        isset($IdTipoComprobante) && $query->where('IdTipoComprobante', $IdTipoComprobante);
        $comprobante = $query->first();
        return response()->json($comprobante);
    }

    public function getRecetaPedientePago(Request $request)
    {
        //SOLO PARA RECETAS QUE NO SON DE FARMACIA
        $idReceta = $request->idReceta;
        $receta = RecetaServ::with(['estado', 'puntoCarga', 'atencion.paciente', 'detalles' => function ($q) {
            $q->where('idEstadoDetalle', 1)->with('item');
        }])->find($idReceta);
        //dd($receta->toArray());
        if ($receta) {
            if ($receta->IdPuntoCarga == 5) {
                throw new \Exception("No se puede pagar una receta de farmacia.");
            }
            if ($receta->idEstado != 1) {
                throw new \Exception("La receta ya fue pagada.");
            }
            return response()->json(new RecetaResource($receta));
        } else {
            throw new \Exception("No se encontró la receta.");
        }
    }

    public function getRecetasPedientesPago(Request $request)
    {
        //SOLO PARA RECETAS QUE NO SON DE FARMACIA
        $query = RecetaServ::where('IdPuntoCarga', '!=', 5)
            ->where('idEstado', 1)
            ->with([
                'estado',
                'puntoCarga',
                'atencion.paciente',
                'detalles' => function ($q) {
                    $q->where('idEstadoDetalle', 1)->with('item');
                }
            ])->orderBy('FechaReceta', 'desc');

        isset($request->date_start) && $query->whereDate('FechaReceta', '>=', $request->date_start);
        isset($request->date_end) && $query->whereDate('FechaReceta', '<=', $request->date_end);
        isset($request->historiaClinica) && $query->whereHas('atencion.paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->historiaClinica);
        });
        isset($request->nroDocumento) && $query->whereHas('atencion.paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->nroDocumento);
        });

        return RecetaResource::collection($query->paginate());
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
        $IdOrdenPago = strtoupper($request->IdOrdenPago);
        //check if is farmacia
        $isFarm = str_contains($IdOrdenPago, 'F');
        if ($isFarm) {
            $preventa = str_replace('F', '', $IdOrdenPago);
            $query = FactOrdenBien::query();
            $query->with('paciente', 'puntoCarga')->pendientePago();
            $query->where('idPreventa', $preventa);
            $record = $query->first();
            if ($record) {
                return response()->json(new FactOrdenBienResource($record));
            } else {
                throw new \Exception("No se encontró la orden de pago.");
            }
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
        $query = CatalogoServicioHosp::with(['producto', 'puntos' => function ($query) {
            $query->whereIn('idPuntoCarga', [2, 21, 22, 20, 23]);
        }])->where('Activo', 1)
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

    public function getPerson(Request $request)
    {
        //validate if type is 1 should have a 8 digit number
        //validate if type is 6 should have a 11 digit number
        $number = $request->number;
        $type = $request->type;
        $request->validate([
            'number' => 'required|digits_between:8,11',
        ]);

        if ($type == 1 || $type == 6) {
            $person = Person::where('number', $number)->whereType($type)->first();
            if (!$person) {
                $type_str = $type == 1 ? 'dni' : 'ruc';
                if ($type_str == 'dni') {
                    $srv_res = WsReniecMQ::basicToPerson($number);
                } else {
                    $srv_res = (object)ServicePersonData::service($type_str, $number);
                }
                if ($srv_res->success) {
                    $data = (object)$srv_res->data;
                    $person = new Person();
                    $person->identity_document_type_id = $type;
                    $person->number = $number;
                    $trn_name = $data->nombre_completo ?? $data->nombre_o_razon_social;
                    $person->name = str_replace(',', '', $trn_name);
                    $person->department_id = $data->ubigeo[0] ?? 0;
                    $person->province_id = $data->ubigeo[1] ?? 0;
                    $person->district_id = $data->ubigeo[2] ?? 0;
                    $person->address = $data->direccion ?? "";
                    $person->full_address = $data->direccion_completa ?? "";
                    $person->condition = $data->condicion ?? 'HABIDO';
                    $person->state = $data->estado ?? 'ACTIVO';
                    $person->save();
                    $person->updateProveedor();
                } else {
                    throw new \Exception($srv_res->message);
                }
            }
            return response()->json($person);
        } else {
            throw new \Exception("La busqueda solo se puede realizar por DNI o RUC.");
        }
    }

    public function consumoPorCuenta(Request $request)
    {
        $cuenta = $request->cuenta;
        $request->validate([
            'cuenta' => 'required|numeric',
        ]);
        $atencion = Atencion::with([
            'OrdenesServicios.OrdenServicioPago.ServicioPagos.Item',
            'PreventasFarm.Detalles',
            'RecetasServ',

            'ServicioIngreso.PuntoCarga',
            'DatosAdicionales',
            'SisFua',
            'AtencionEmergencia',
            'TipoServicio',
            'Origen',
            'MedicoIngreso',
            'Gravedad',
            'FuenteFinanciamiento',
            'TipoFinanciamiento',
            'Cuenta',
            'Paciente',
            'SolicitudesProcedimientos',
            'OrdenesTerapias',
            'Procedimientos',
            'EstanciaActual',
        ])
            // ->whereHas('OrdenesServicios')
            // ->whereHas('PreventasFarm')
            // ->whereHas('RecetasServ')
            // ->where('idFuenteFinanciamiento', 1)
            ->where('IdCuentaAtencion', $cuenta)
            ->first();
        if (!$atencion) {
            throw new \Exception("No se encontró atención asociada a este N° Cuenta.");
        }

        return response()->json(AtencionConsumoResource::make($atencion));
    }
}
