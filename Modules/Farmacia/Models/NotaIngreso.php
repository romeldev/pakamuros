<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

use App\Models\Facturacion\Proveedor;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Carbon\Carbon;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactBienPago;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;

class NotaIngreso extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "farmMovimientoNotaIngreso";
    protected $primaryKey   = ["MovNumero", "MovTipo"];
    public $incrementing    = false;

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
        'idUsuarioModifica'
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
        'idUsuarioModifica' => 'integer'
    ];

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
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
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

    public static function store($request)
    {
        $detalles = $request->Detalles;
        if ($request->IdCuenta > 0) {
            $cuenta = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->first();
            $request->IdPaciente = $cuenta->IdPaciente;
            $request->IdFuenteFinanciamiento = $cuenta->idFuenteFinanciamiento;
            $request->IdTipoFinanciamiento = $cuenta->IdTipoFinanciamiento;
        }
        if ($request->IdComprobantePago > 0) {
            $DocumentoNumero = strtoupper($request->Serie) . '-' . cajaDocNumeroFormat($request->Correlativo);
            // $request->DocumentoNumero = $DocumentoNumero;
            foreach ($detalles as $key => $item) {
                $detalles[$key]['DocumentoNumero'] = $DocumentoNumero;
            }
        }
        /**********  graba tabla correlativos farmTipoDocumentos  ***************/
        $numDoc = TipoDocumento::devuelveYActualizaCorrelativo(1);
        $request->MovNumero = $numDoc;
        $request->MovTipo = 'E';
        $request->Total = collect($request->Detalles)->sum('Total');
        $movIngreso = new MovIngreso();
        $movIngreso->saveData($request);
        /************** Graba nuevo proveedor ***************/
        if (isset($request->RUC)) {
            //register provider if not exists
            $proveedor = Proveedor::where('Ruc', $request->RUC)->first();
            $request->IdProveedor = $proveedor->IdProveedor;
        }
        $notaIngreso = new NotaIngreso();
        $notaIngreso = $notaIngreso->saveData($request);

        /**graba tabla farmMovimientosDetalle,farmSaldo,farmSaldoDetalle */
        $movDetalles = $movIngreso->storeDetalles($detalles);
        /*********  graba Devoluciones  de Pacientes***************/
        if ($request->IdTipoConcepto == 21 && $request->IdCuenta > 0 && !isset($request->IdComprobantePago)) {
            $temps = $notaIngreso->storeBienDevoluciones($detalles, $request);
        }
        /********* solo actualiza PRECIO ULTIMA COMPRA para CONCEPTOS=Compra/Encargo***/
        if ($request->IdTipoConcepto == 1 || $request->IdTipoConcepto == 2) {
            foreach ($detalles as $key => $item) {
                $producto = CatalogoBienInsumo::find($item['IdProducto']);
                $producto->PrecioUltimaCompra = $item['Precio'];
                $producto->save();
            }
        }
    }

    public function saveData($request): NotaIngreso
    {
        $this->DocumentoFechaRecepcion = $request->FechaRecepcion;
        $this->OrigenIdTipo = $request->DocumentoOrigenId;
        $this->OrigenNumero = $request->DocumentoOrigenNumero;
        $this->OrigenFecha = $request->FechaDocOrigen;
        $this->idProveedor = $request->IdProveedor;
        $this->idTipoCompra = $request->IdTipoCompra;
        $this->idTipoProceso = $request->IdTipoProceso;
        $this->NumeroProceso = $request->NumeroProceso;
        $this->idPaciente = $request->IdPaciente;
        $this->idCuentaAtencion = $request->IdCuenta;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->idComprobantePago = $request->IdComprobantePago;
        if (isset($this->MovNumero) && isset($this->MovTipo)) {
            $this->FechaModificacion = $request->FechaModificacion;
            $this->idUsuarioModifica = $request->idUsuarioModifica;
        } else {
            $this->MovNumero = $request->MovNumero;
            $this->MovTipo = $request->MovTipo;
        }
        $this->save();
        return $this;
    }

    public function storeBienDevoluciones($detalles, $request)
    {
        $new = new FacturacionBienesDevoluciones();
        $new->MovNumeroE = $this->MovNumero;
        $new->MovTipoE = $this->MovTipo;
        $new->IdEstadoDevolucion = 2;
        $new->IdComprobantePago = 0;
        $new->IdUsuarioAutoriza = auth()->id();
        $new->FechaAutoriza = Carbon::now()->format('Y-m-d H:i:s');
        $temps = collect([]);
        foreach ($detalles as $key => $item) {
            $new->MovNumero = $item['MovNumero'];
            $new->MovTipo = $item['MovTipo'];
            $new->idProducto = $item['IdProducto'];
            $new->CantidadAdevolver = $item['Cantidad'];
            $new->save();

            $tipoFinanciamiento = TipoFinanciamiento::find($request->IdTipoFinanciamiento);
            if ($tipoFinanciamiento->GeneraReciboPago) {
                $bienPago = FactBienPago::where('IdOrden', $item['IdOrden'])
                    ->where('IdProducto', $item['IdProducto'])->first();
                $bienPago->CantidadPagar = $bienPago->CantidadPagar - $item['Cantidad'];
                $bienPago->PrecioVenta = $item['Precio'];
                $bienPago->TotalPagar = $bienPago->CantidadPagar * $item['Precio'];
                $bienPago->save();
            } else {
                $bienFinan = FacturacionBienFinanciamiento::where('MovNumero', $item['MovNumero'])
                    ->where('MovTipo', $item['MovTipo'])
                    ->where('IdProducto', $item['IdProducto'])
                    ->where('IdTipoFinanciamiento', $tipoFinanciamiento->IdTipoFinanciamiento)
                    ->first();
                $bienFinan->PrecioFinanciado = $item['Precio'];
                $bienFinan->CantidadFinanciada = $bienFinan->CantidadFinanciada - $item['Cantidad'];
                $bienFinan->TotalFinanciado = $bienFinan->CantidadFinanciada * $item['Precio'];
                $bienFinan->idEstadoFacturacion = 1;
                $bienFinan->save();
            }

            $temps->push($new);
        }
        return $temps;
    }
}
