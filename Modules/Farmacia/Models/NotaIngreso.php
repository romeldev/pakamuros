<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Support\Arr;
use Awobaz\Compoships\Compoships;

use App\Models\Facturacion\Proveedor;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactBienPago;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;

class NotaIngreso extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoNotaIngreso";
    protected $primaryKey   = "MovNumero";
    public $incrementing    = false;
    protected $appends = ['DocumentoOrigenId', 'DocumentoOrigenNumero', 'DocumentoOrigenFecha'];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'DocumentoFechaRecepcion',
        'OrigenIdTipo',
        'OrigenNumero',
        'OrigenFecha',
        'idProveedor',
        'idTipoCompra',
        'idTipoProceso',
        'NumeroProceso',
        'idPaciente',
        'idCuentaAtencion',
        'idFuenteFinanciamiento',
        'idComprobantePago',
        'FechaModificacion',
        'idUsuarioModifica',
        //new
        'MovOrigenNumero'
    ];

    protected $casts = [
        'MovNumero' => 'integer',
        'DocumentoFechaRecepcion' => 'datetime',
        'OrigenIdTipo' => 'integer',
        'OrigenNumero' => 'integer',
        'OrigenFecha' => 'date',
        'idProveedor' => 'integer',
        'idTipoCompra' => 'integer',
        'idTipoProceso' => 'integer',
        'idPaciente' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'idComprobantePago' => 'integer',
        'FechaModificacion' => 'datetime',
        'idUsuarioModifica' => 'integer',
        'MovOrigenNumero' => 'integer'
    ];

    protected static function booted()
    {
        static::addGlobalScope('NotaIngreso', function ($query) {
            $query->where('MovTipo', 'E');
        });
    }

    public function scopeWhereNroDocumento($query, $nroDocumento)
    {
        $value = trim($nroDocumento);
        if (esEntero($nroDocumento)) {
            $value = (int) $nroDocumento;
            return $query->where(DB::raw("TRY_CAST(OrigenNumero AS BIGINT)"), $value);
        } else {
            return $query->where(DB::raw("RTRIM(LTRIM(OrigenNumero))"), $value)
                ->whereNotNull('OrigenNumero');
        }
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function tipoCompra()
    {
        return $this->belongsTo(FarmTipoCompra::class, 'idTipoCompra', 'idTipoCompra');
    }

    public function tipoProceso()
    {
        return $this->belongsTo(TipoProceso::class, 'idTipoProceso', 'idTipoProceso');
    }

    public function movimiento()
    {
        return $this->belongsTo(MovIngreso::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function movSalida()
    {
        return $this->belongsTo(MovSalida::class, 'MovOrigenNumero', 'MovNumero');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }
    // devoluciones de pacientes
    public function devoluciones()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumeroE', 'MovTipoE'], ['MovNumero', 'MovTipo']);
    }

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago', 'IdComprobantePago')->withDefault();
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'idProveedor', 'idProveedor')->withDefault();
    }

    public function getDocumentoOrigenIdAttribute()
    {
        return $this->OrigenIdTipo;
    }

    public function setDocumentoOrigenIdAttribute($value)
    {
        $this->OrigenIdTipo = $value;
    }

    public function getDocumentoOrigenNumeroAttribute()
    {
        return $this->OrigenNumero;
    }

    public function setDocumentoOrigenNumeroAttribute($value)
    {
        $this->OrigenNumero = $value;
    }

    public function getDocumentoOrigenFechaAttribute()
    {
        return $this->OrigenFecha;
    }

    public function setDocumentoOrigenFechaAttribute($value)
    {
        $this->OrigenFecha = $value;
    }

    public static function store($request)
    {
        $detalles = $request['Detalles'];
        $docs = array_unique(Arr::pluck($detalles, 'DocumentoNumero'));
        $comprobantes = CajaComprobantePago::whereRaw("CONCAT(NroSerie, '-', NroDocumento) IN ('" . implode("','", $docs) . "')")->get();
        if ($request['IdCuenta'] > 0) {
            $cuenta = Atencion::where('IdCuentaAtencion', $request['IdCuenta'])->first();
            $request['IdPaciente'] = $cuenta->IdPaciente;
            $request['IdFuenteFinanciamiento'] = $cuenta->idFuenteFinanciamiento;
            $request['IdTipoFinanciamiento'] = $cuenta->IdTipoFinanciamiento;
            //valida si existe comprobante de pago
            $comprobante = $comprobantes->first();
            if (!empty($comprobante)) {
                $request['IdComprobantePago'] = $comprobante->IdComprobantePago;
            }
        }
        $esDevolucionPaciente = ($request['IdTipoConcepto'] == 21 && $request['IdCuenta'] > 0 && trim($request['IdComprobantePago']) == "");
        if ($esDevolucionPaciente) {
            $request['IdTipoFinanciamiento'] = $detalles[0]['IdTipoFinanciamiento'];
            $request['IdFuenteFinanciamiento'] = $detalles[0]['IdFuenteFinanciamiento'];
        }

        if ($request['IdComprobantePago'] > 0) {
            $DocumentoNumero = strtoupper($request['Serie']) . '-' . cajaDocNumeroFormat($request['Correlativo']);
            foreach ($detalles as $key => $item) {
                $detalles[$key]['DocumentoNumero'] = $DocumentoNumero;
            }
        }
        $concepto = TipoConcepto::find($request['IdTipoConcepto']);
        /**********  graba tabla correlativos farmTipoDocumentos  ***************/
        $numDoc = TipoDocumento::devuelveYActualizaCorrelativo(1);
        $request['MovNumero'] = $numDoc;
        $request['MovTipo'] = 'E';
        $request['Total'] = collect($detalles)->sum('Total');
        $movIngreso = new MovIngreso();
        $movIngreso->saveData($request);
        /************** Graba nuevo proveedor ***************/
        if (trim($request['RUC']) != "") {
            //register provider if not exists
            $proveedor = Proveedor::firstWhere('Ruc', $request['RUC']);
            $request['IdProveedor'] = $proveedor->idProveedor;
        }
        $notaIngreso = new NotaIngreso();
        $notaIngreso = $notaIngreso->saveData($request);

        /**graba tabla farmMovimientosDetalle,farmSaldo,farmSaldoDetalle */
        $movDetalles = $movIngreso->storeDetalles($detalles, $concepto->AplicaUtilidades);
        /*********  graba Devoluciones  de Pacientes***************/
        if ($esDevolucionPaciente) {
            $temps = $notaIngreso->storeBienDevoluciones($detalles, $request);
        }
        /********* solo actualiza PRECIO ULTIMA COMPRA para CONCEPTOS=Compra/Encargo***/
        if ($request['IdTipoConcepto'] == 1 || $request['IdTipoConcepto'] == 2) {
            foreach ($detalles as $key => $item) {
                $producto = CatalogoBienInsumo::find($item['IdProducto']);
                $producto->PrecioUltCompra = $item['Precio'];
                $producto->save();
            }
        }

        return $notaIngreso;
    }

    public function anular($request)
    {
        $request['IdEstadoMovimiento'] = 0;
        $request['FechaAnulacion'] = Carbon::now()->format('Y-m-d H:i:s');
        $request['IdUsuarioAnulacion'] = auth()->id();
        $DesdeNotaSalida = $request['DesdeNotaSalida'] ?? false;
        $movIngreso = $this->movimiento;
        if ($movIngreso->idEstadoMovimiento == 0) throw new \Exception("El movimiento ingreso ya se encuentra anulado");
        if (!empty($this->MovOrigenNumero) && !$DesdeNotaSalida) throw new \Exception("Los ingresos generados automaticamente se anulan desde su salida");
        $movIngreso->saveData($request);
        $detalles = collect($request['Detalles']);
        $params = $request['Parametros'];
        $param220 = $params->where('IdParametro', 220)->first()->ValorTexto;
        /*********  Elimina Devoluciones del Paciente ***************/
        if ($request['IdTipoConcepto'] == 21 && $request['IdCuenta'] > 0 && trim($request['IdComprobantePago']) == "") {
            $request['IdFuenteFinanciamiento'] = $this->idFuenteFinanciamiento;
            $request['IdTipoFinanciamiento'] = $this->fuenteFinanciamiento->IdTipoFinanciamiento;
            $this->anularBienDevoluciones($detalles, $request);
        }
        /*********  devuelve saldos de farmSaldo,farmSaldoDetalle  ***************/
        $movIngreso->anularDetalles($detalles, $param220);
        return $this;
    }

    public function saveData($request): NotaIngreso
    {
        $this->DocumentoFechaRecepcion = $request['FechaRecepcion'];
        $this->DocumentoOrigenId = $request['DocumentoOrigenId'];
        $this->DocumentoOrigenNumero = $request['DocumentoOrigenNumero'];
        $this->DocumentoOrigenFecha = $request['FechaDocOrigen'];
        $this->MovOrigenNumero = $request['MovOrigenNumero'];
        $this->idProveedor = $request['IdProveedor'];
        $this->idTipoCompra = $request['IdTipoCompra'];
        $this->idTipoProceso = $request['IdTipoProceso'];
        $this->NumeroProceso = $request['NumeroProceso'];
        $this->idPaciente = $request['IdPaciente'];
        $this->idCuentaAtencion = $request['IdCuenta'];
        $this->idFuenteFinanciamiento = $request['IdFuenteFinanciamiento'];
        $this->idComprobantePago = $request['IdComprobantePago'];
        if (isset($this->MovNumero) && isset($this->MovTipo)) {
            $this->FechaModificacion = $request['FechaModificacion'];
            $this->idUsuarioModifica = $request['idUsuarioModifica'];
        } else {
            $this->MovNumero = $request['MovNumero'];
            $this->MovTipo = $request['MovTipo'];
        }
        $this->save();
        return $this;
    }

    public function storeBienDevoluciones($detalles, $request)
    {
        $tipoFinanciamiento = TipoFinanciamiento::find($request['IdTipoFinanciamiento']);
        $new = new FacturacionBienesDevoluciones();
        $new->MovNumeroE = $this->MovNumero;
        $new->MovTipoE = $this->MovTipo;
        $new->IdEstadoDevolucion = 2;
        $new->IdComprobantePago = 0;
        $new->IdUsuarioAutoriza = auth()->id();
        $new->FechaAutoriza = Carbon::now()->format('Y-m-d H:i:s');
        $new->LockWeb = 1;
        $temps = collect();
        foreach ($detalles as $key => $item) {
            $temp = clone $new;
            $temp->MovNumero = $item['MovNumero'];
            $temp->MovTipo = $item['MovTipo'];
            $temp->idProducto = $item['IdProducto'];
            $temp->IdTipoSalidaBienInsumo = $item['IdTipoSalidaBienInsumo'];
            $temp->Lote = $item['Lote'];
            $temp->FechaVencimiento = $item['FechaVencimiento'];
            $temp->RegistroSanitario = $item['RegistroSanitario'];
            $temp->CantidadAdevolver = $item['Cantidad'];
            $temp->save();

            if ($tipoFinanciamiento->GeneraReciboPago) {
                $bienPago = FactBienPago::query()
                    ->where('IdOrden', $item['IdOrden'])
                    ->where('IdProducto', $item['IdProducto'])
                    ->where(function ($query) use ($item) {
                        $query->whereNull('Lote') // registros sin lote
                            ->orWhere(function ($q) use ($item) {
                                $q->whereNotNull('Lote') // registros con lote
                                    ->where('Lote', $item['Lote'])
                                    ->where('FechaVencimiento', $item['FechaVencimiento'])
                                    ->where('RegistroSanitario', $item['RegistroSanitario']);
                            });
                    })
                    ->first();
                $bienPago->CantidadPagar = $bienPago->CantidadPagar - $item['Cantidad'];
                $bienPago->PrecioVenta = $item['Precio'];
                $bienPago->TotalPagar = $bienPago->CantidadPagar * $item['Precio'];
                $bienPago->save();
            } else {
                $bienFinan = FacturacionBienFinanciamiento::query()
                    ->where('MovNumero', $item['MovNumero'])
                    ->where('MovTipo', $item['MovTipo'])
                    ->where('IdProducto', $item['IdProducto'])
                    ->where('IdTipoFinanciamiento', $item['IdTipoFinanciamiento'])
                    ->where(function ($query) use ($item) {
                        $query->whereNull('Lote') // registros sin lote
                            ->orWhere(function ($q) use ($item) {
                                $q->whereNotNull('Lote') // registros con lote
                                    ->where('Lote', $item['Lote'])
                                    ->where('FechaVencimiento', $item['FechaVencimiento'])
                                    ->where('RegistroSanitario', $item['RegistroSanitario']);
                            });
                    })
                    ->first();
                if (empty($bienFinan)) {
                    throw new \Exception("HGJ NO SE ENCONTRO EL BIEN FINANCIADO EN LA TABLA 'FacturacionBienesFinanciamientos'", 1);
                };
                $bienFinan->PrecioFinanciado = $item['Precio'];
                $bienFinan->CantidadFinanciada = $bienFinan->CantidadFinanciada - $item['Cantidad'];
                $bienFinan->TotalFinanciado = $bienFinan->CantidadFinanciada * $item['Precio'];
                $bienFinan->idEstadoFacturacion = 1;
                $bienFinan->save();
            }

            $temps->push($temp);
        }
        return $temps;
    }

    public function anularBienDevoluciones($detalles, $request)
    {
        $tipoFinanciamiento = TipoFinanciamiento::find($request['IdTipoFinanciamiento']);
        $devoluciones = $this->devoluciones;
        foreach ($devoluciones as $key => $row) {
            $items = $detalles->where('IdProducto', $row->idProducto);
            $cantidad = $items->sum('Cantidad');
            $item = $items->first();
            if ($tipoFinanciamiento->GeneraReciboPago) {
                throw new \Exception("HGJ ANULAR ORDEN QUE GENERA RECIBO PENDIENTE DE IMPLEMENTAR", 1);
                $bienPago = FactBienPago::query()
                    ->where('IdOrden', $item['IdOrden'])
                    ->where('IdProducto', $item['IdProducto'])
                    ->where(function ($query) use ($item) {
                        $query->whereNull('Lote') // registros sin lote
                            ->orWhere(function ($q) use ($item) {
                                $q->whereNotNull('Lote') // registros con lote
                                    ->where('Lote', $item['Lote'])
                                    ->where('FechaVencimiento', $item['FechaVencimiento'])
                                    ->where('RegistroSanitario', $item['RegistroSanitario']);
                            });
                    })
                    ->first();
                $bienPago->CantidadPagar = $bienPago->CantidadPagar + $cantidad;
                $bienPago->TotalPagar = $bienPago->CantidadPagar * $bienPago->PrecioVenta;
                $bienPago->save();
            } else {
                $bienFinan = FacturacionBienFinanciamiento::query()
                    ->where('MovNumero', $row->MovNumero)
                    ->where('MovTipo', $row->MovTipo)
                    ->where('IdProducto', $row->idProducto)
                    ->where('IdTipoFinanciamiento', $tipoFinanciamiento->IdTipoFinanciamiento)
                    ->where(function ($query) use ($item) {
                        $query->whereNull('Lote') // registros sin lote
                            ->orWhere(function ($q) use ($item) {
                                $q->whereNotNull('Lote') // registros con lote
                                    ->where('Lote', $item['Lote'])
                                    ->where('FechaVencimiento', $item['FechaVencimiento'])
                                    ->where('RegistroSanitario', $item['RegistroSanitario']);
                            });
                    })
                    ->first();
                if (empty($bienFinan)) {
                    throw new \Exception("HGJ NO SE ENCONTRO EL BIEN FINANCIADO EN LA TABLA 'FacturacionBienesFinanciamientos'", 1);
                };
                $bienFinan->CantidadFinanciada = $bienFinan->CantidadFinanciada + $cantidad;
                $bienFinan->TotalFinanciado = $bienFinan->CantidadFinanciada * $bienFinan->PrecioFinanciado;
                $bienFinan->save();
            }
        }
        $this->devoluciones()->delete();
    }
}
