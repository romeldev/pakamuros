<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\Traits\HasCompositePrimaryKey;
use App\User;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\Documento;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Farmacia\Models\EstadoMovimiento;
use Modules\Farmacia\Models\TipoDocumento;

class FarmMovimiento extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "farmMovimiento";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = ["MovNumero", "MovTipo"];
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

    public function detalles()
    {
        return $this->hasMany(FarmMovimientoDetalle::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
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

    public function ordenBien(){
        return $this->belongsTo(FactOrdenBien::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function documentoView(){
        return $this->hasOne(MovDocumentoView::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo'])->withDefault();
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
        $request->DocumentoNumero = $documentoLocked->NroSerie . '-' . $documentoLocked->NroDocumentoFmt;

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

        $request->GeneraPago = $tipoFinanciamiento->GeneraReciboPago;
        $request->EsPlanAtencion = false;
        if ($tipoFinanciamiento->esFuenteFinanciamiento) {
            $request->EsPlanAtencion = true;
        } else {
            //Servicio Social genera datos en tablas de FACTURACION
            if ($tipoFinanciamiento->IdTipoFinanciamiento == 9) {
                $request->EsPlanAtencion = true;
                $request->GeneraPago = false;
            }
        }

        if ($request->GeneraPago) {
            $ordenBien = new FactOrdenBien();
            $request->IdEstadoFacturacion  = 1; //registrado
            $request->IdPreventa = 0;
            $request->IdPuntoCarga  = 5; //Farmacia
            $ordenBien->saveOrden($request);
        }

        /*graba tabla farmMovimientosVentasDetalle, FacturacionBienesFinanciamientos */
        $farmMovVta->storeDetalles($detalles);

        if (!$request->GeneraPago && $request->EsPlanAtencion) {
            $farmMovVta->storeFactBienesFinanciamientos($detalles);
        }

        /*graba tabla FacturacionBienesPagos ,solo si idtipofinanciamiento=5 (cred.hospit) */
        if ($request->GeneraPago && $request->EsPlanAtencion) {
            $ordenBien->storeDetalles($detalles);
        }

        /** Receta automatica debb-03/04/2012 */
        if ($request->IdReceta > 0) {
            $receta = RecetaFarm::find($request->IdReceta);
            $receta->idEstado = 2; //Atendido
            $receta->save();
            auditSIGH($receta, 'M', null, 'RecetaCabeceraModificar');
            $receta->saveDespacho($detalles, $request->DocumentoNumero);
        }

        if ($request->IdCuenta > 0) {
            /*HGJ-PENDIENTE POR IMPLEMENTAR
            FacturacionCuentasAtencionPtosActualizar
            FuaActualizaDespachosEnFarmacia
            */
        }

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

    public static function anularNotaSalida($request)
    {
        $mov = FarmMovimiento::where('MovNumero', $request->MovNumero)
            ->where('MovTipo', $request->MovTipo)
            ->first();
        if (!$mov) {
            throw new \Exception("No se encontró el movimiento {$request->MovNumero}");
        }
        if ($mov->idEstadoMovimiento == 0) {
            throw new \Exception("El movimiento {$request->MovNumero} ya está anulado");
        }
        $date = Carbon::now();

        $mov->fechaAnulacion = $date->format('Y-m-d H:i:s');
        $mov->idUsuarioAnulacion = auth()->id();
        $mov->idEstadoMovimiento = 0;
        $mov->save();
        auditSIGH("FarmMovimiento/S/$request->MovNumero", 'E', 0);

        /** anula tabla FactOrdenesBienes  */
        $ordenBien = FactOrdenBien::where('MovNumero', $request->MovNumero)
            ->where('MovTipo', $request->MovTipo)
            ->first();
        if ($ordenBien && $ordenBien->idEstadoFacturacion == 1) {
            $ordenBien->idEstadoFacturacion = 9; //Anulado
            $ordenBien->save();
        }

        FacturacionBienFinanciamiento::where('MovNumero', $request->MovNumero)
            ->where('MovTipo', $request->MovTipo)
            ->update(['idEstadoFacturacion' => 9]);

        /**  devuelve saldos de farmSaldo,farmSaldoDetalle  */
        $mov->anularDetalle();

        /**  Receta automatica debb-03/04/2012 */
        if ($request->IdReceta > 0) {
            RecetaFarm::revertirDespachoRecetaYDetalle($request->IdReceta, 0);
        }

        return $mov;
    }

    public function storeDetalles($detalles, int $param220)
    {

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
                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $detalle['Cantidad'],
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $detalle['Cantidad'],
                        $currentDate,
                        $saldo->Lote,
                        $fechaVenc,
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    $farmMovDet->Cantidad         = (int)$detalle['Cantidad'];
                    $farmMovDet->Total            = $detalle['Total'];
                    $farmMovDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $detalle['Cantidad'] -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $cantidadActual,
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $cantidadActual,
                        $currentDate,
                        $saldo->Lote,
                        $fechaVenc,
                        $detalle['Precio'],
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $detalle['Precio'];
                    $farmMovDet->save();
                }
            }
        }
    }

    public function anularDetalle()
    {
        $detalles = $this->detalles;
        $current = Carbon::now()->format('d-m-Y H:i:s');
        foreach ($detalles as $detalle) {
            $fechaVenc = $detalle->FechaVencimiento->format('d-m-Y H:i:s');
            Saldo::actualizaSaldosPorProducto(
                'E',
                $this->idAlmacenOrigen,
                $detalle->idProducto,
                $detalle->Lote,
                $fechaVenc,
                $detalle->Cantidad,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
            Saldo::actualizaSaldosMensual(
                'E',
                $this->idAlmacenOrigen,
                $detalle->idProducto,
                $detalle->Cantidad,
                $current,
                $detalle->Lote,
                $fechaVenc,
                $detalle->Precio,
                $detalle->IdTipoSalidaBienInsumo
            );
        }
    }
}
