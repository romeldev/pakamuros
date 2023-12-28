<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\Models\Parametros;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\User;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Caja\Models\Documento;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Farmacia\Models\EstadoMovimiento;
use Modules\Farmacia\Models\TipoDocumento;
use Modules\Farmacia\Rules\ConsistenciaSISRule;

class FarmMovimiento extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimiento";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";
    protected $dates        = ["fechaAnulacion", "fechaCreacion"];

    protected $fillable     = [
        "MovNumero",
        "MovTipo",
        "idAlmacenOrigen",
        "idAlmacenDestino",
        "idTipoConcepto",
        "DocumentoIdtipo",
        "DocumentoNumero",
        "Observaciones",
        "Total",
        "idMotivoAnulacion",
        "fechaAnulacion",
        "idUsuarioAnulacion",
        "fechaCreacion",
        "idUsuario",
        "idEstadoMovimiento"
    ];

    protected $casts = [
        "idAlmacenOrigen" => "integer",
        "idTipoConcepto" => "integer",
        "idAlmacenDestino" => "integer",
        "DocumentoIdtipo" => "integer",
        "idMotivoAnulacion" => "integer",
        "idUsuarioAnulacion" => "integer",
        "idUsuario" => "integer",
        "idEstadoMovimiento" => "integer",
        "fechaCreacion" => "datetime",
        "Total" => "float",
    ];

    public static function movimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->table("farmMovimientoVentas")
            ->where('movNumero', $mov_numero)
            ->first();
    }
    public static function detallesMovimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->select("exec FarmMovimientoVentasDetalleSeleccionarPorMovNumero @MovNumero = '$mov_numero', @MovTipo = 'S';");
    }

    public function venta()
    {
        return $this->belongsTo(FarmMovimientoVenta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function notaIngreso()
    {
        return $this->belongsTo(FarmMovimientoNotaIngreso::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function tipoConcepto()
    {
        return $this->belongsTo(FarmTipoConcepto::class, 'idTipoConcepto', 'idTipoConcepto');
    }

    public function origen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacenOrigen', 'idAlmacen');
    }

    public function destino()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacenDestino', 'idAlmacen');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoMovimiento::class, 'idEstadoMovimiento', 'idEstadoMovimiento');
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'idUsuario', 'IdEmpleado');
    }

    public function tipoDocumento(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'DocumentoIdtipo', 'idTipoDocumento');
    }

    public static function storeVentaDirecta($request): FarmMovimiento
    {
        //HGJ-PENDIENTE POR IMPLEMENTAR
        // $validation = (new ConsistenciaSISRule($request->IdCuenta,$param302, $param326, $request->Detalles))->passes("ConsistenciaSIS",$request->IdCuenta);

        $tipoFinanciamiento = TipoFinanciamiento::find($request->IdTipoFinanciamiento);
        $params = $request->Parametros;
        $param220 = $params->where('IdParametro', 220)->first()->ValorTexto; //FDIASVTA
        $detalles = $request->Detalles;

        /*graba tabla correlativos farmTipoDocumentos*/
        $request->MovNumero = TipoDocumento::devuelveYActualizaCorrelativo(2);

        /*graba tabla correlativos CajaNroDocumento (Devuelve Ticket=serie+correlativo)*/
        $IdCaja = $params->where('IdParametro', 225)->first()->ValorTexto;
        $IdTipoComprobante = $params->where('IdParametro', 226)->first()->ValorTexto;
        $documentoLocked = Documento::WhereCaja($IdCaja)->WhereTipo($IdTipoComprobante)->lockForUpdate()->first();
        $documentoLocked->incrementarNroDocumento();
        $request->NroDocumento = $documentoLocked->NroSerie . '-' . $documentoLocked->NroDocumentoFmt;

        /*graba tabla Movimientos*/
        $request->MovTipo = 'S';
        $request->DocumentoIdtipo = $params->where('IdParametro', 227)->first()->ValorTexto;
        $request->IdTipoConcepto = $tipoFinanciamiento->idTipoConcepto;
        $request->IdAlmacenOrigen = $request->IdAlmacen;
        $request->IdAlmacenDestino = 0;
        $request->Total = collect($detalles)->sum('Total');
        $farmMov = new FarmMovimiento();
        $farmMov->saveVentaDirecta($request);

        /* graba tabla MovimientosVentas */
        $farmMovVta = new FarmMovimientoVenta();
        $farmMovVta->saveMovimiento($request);

        /**graba tabla farmMovimientosDetalle,farmSaldo,farmSaldoDetalle */
        $farmMov->storeDetalles($detalles, $param220);

        $request->GeneraPago = $tipoFinanciamiento->GeneraPago;
        $request->EsPlanAtencion = false;
        if ($tipoFinanciamiento->esFuenteFinanciamiento){
            $request->EsPlanAtencion = true;
        }else{
            //Servicio Social genera datos en tablas de FACTURACION
            if ($tipoFinanciamiento->IdTipoFinanciamiento == 9) {
                $request->EsPlanAtencion = true;
                $request->GeneraPago = false;
            }
        }

        if ($request->GeneraPago){
            $ordenBien = new FactOrdenBien();
            $request->IdEstadoFacturacion  = 1; //registrado
            $request->IdPreventa = 0;
            $request->IdPuntoCarga  = 5; //Farmacia
            $ordenBien->saveOrden($request);
        }

        /*graba tabla farmMovimientosVentasDetalle, FacturacionBienesFinanciamientos */
        $farmMovVta->storeDetalles($detalles);

        if (!$request->GeneraPago && $request->EsPlanAtencion){
            $farmMovVta->storeFactBienesFinanciamientos($detalles);
        }


        dd($farmMovVta);

        return $farmMov;
    }

    public function saveVentaDirecta($request)
    {
        $action = 'A';
        $this->idAlmacenOrigen = $request->IdAlmacenOrigen;
        $this->idAlmacenDestino = $request->IdAlmacenDestino;
        $this->idTipoConcepto = $request->IdTipoConcepto;
        $this->DocumentoIdtipo = $request->DocumentoIdtipo;
        $this->DocumentoNumero = $request->DocumentoNumero;
        $this->Observaciones = $request->Observaciones;
        $this->Total = $request->Total;
        if (isset($this->MovNumero) && isset($this->MovTipo)) {
            //EDIT ACTIONS
            $this->idEstadoMovimiento = $request->IdEstadoMovimiento;
            $this->idMotivoAnulacion = $request->IdMotivoAnulacion;
            $this->fechaAnulacion = $request->FechaAnulacion;
            $this->idUsuarioAnulacion = $request->IdUsuarioAnulacion;
            $action = 'M';
        } else {
            $this->MovNumero = $request->MovNumero;
            $this->MovTipo = $request->MovTipo;
            $this->fechaCreacion = Carbon::now()->format('Y-m-d H:i:s');
            $this->idUsuario = auth()->id();
            $this->idEstadoMovimiento = 1;
        }
        $this->save();
        auditSIGH("FarmMovimiento/S/$this->MovNumero", $action, 0);
        return $this;
    }

    public function storeDetalles($detalles,int $param220){

        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $itemNumber = 1;
        foreach ($detalles as $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detalle['DBSaldos'];
            $fechaMinDespacho = Carbon::now()->addDays($param220);
            $saldos = $saldos->where('FechaVencimiento', '>=', $fechaMinDespacho->format('Y-m-d'));
            $stockTotal = $saldos->sum('Cantidad');
            if ($stockTotal < $detalle['Cantidad']) {
                throw new \Exception("No hay suficiente stock del producto {$detalle['Codigo']}");
            }
            $cantOriginal = $detalle['Cantidad'];
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $farmMovDet = new FarmMovimientoDetalle();
                $farmMovDet->MovNumero      = $this->MovNumero;
                $farmMovDet->MovTipo        = 'S';
                $farmMovDet->idProducto     = $detalle['IdProducto'];
                $farmMovDet->Precio           = $detalle['Precio'];
                $farmMovDet->Lote             = $saldo->Lote;
                $farmMovDet->FechaVencimiento = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                $farmMovDet->Item            = $itemNumber;
                $itemNumber++;
                if ($saldo->Cantidad >= $detalle['Cantidad']) {
                    //FarmActualizaSaldosPorProducto
                    $saldo->Cantidad -= $detalle['Cantidad'];
                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $detalle['Cantidad'], $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $detalle['Cantidad'], $currentDate, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    $farmMovDet->Cantidad         = (int)$detalle['Cantidad'];
                    $farmMovDet->Total            = $detalle['Total'];
                    $farmMovDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $detalle['Cantidad'] -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $cantidadActual, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $cantidadActual, $currentDate, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $detalle['Precio'];
                    $farmMovDet->save();
                }
            }
        }
    }

    public function storeDetailsFarm(array $detalles)
    {
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $itemNumber = 1;
        foreach ($detalles as $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detalle['DBSaldos'];
            $stockTotal = $saldos->sum('Cantidad');
            if ($stockTotal < $detalle['Cantidad']) {
                throw new \Exception("No hay suficiente stock del producto {$detalle['Codigo']}");
            }
            $cantOriginal = $detalle['Cantidad'];
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $farmMovDet = new FarmMovimientoDetalle();
                $farmMovDet->MovNumero      = $this->MovNumero;
                $farmMovDet->MovTipo        = 'S';
                $farmMovDet->idProducto     = $detalle['IdProducto'];
                $farmMovDet->Precio           = $detalle['Precio'];
                $farmMovDet->Lote             = $saldo->Lote;
                $farmMovDet->FechaVencimiento = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                $farmMovDet->Item            = $itemNumber;
                $itemNumber++;
                if ($saldo->Cantidad >= $detalle['Cantidad']) {
                    //FarmActualizaSaldosPorProducto
                    $saldo->Cantidad -= $detalle['Cantidad'];
                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $detalle['Cantidad'], $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $detalle['Cantidad'], $currentDate, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    $farmMovDet->Cantidad         = (int)$detalle['Cantidad'];
                    $farmMovDet->Total            = $detalle['Total'];
                    $farmMovDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $detalle['Cantidad'] -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $cantidadActual, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $cantidadActual, $currentDate, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $detalle['Precio'];
                    $farmMovDet->save();
                }
            }
            //farmMovimientoVentasDetalleAgregar
            $farmMovVtaDet = new FarmMovimientoVentaDetalle();
            $farmMovVtaDet->MovNumero = $this->MovNumero;
            $farmMovVtaDet->MovTipo = 'S';
            $farmMovVtaDet->idProducto = $detalle['IdProducto'];
            $farmMovVtaDet->cantidad = $cantOriginal;
            $farmMovVtaDet->precio = $detalle['Precio'];
            $farmMovVtaDet->total = $detalle['Total'];
            $farmMovVtaDet->save();
        }
    }
}
