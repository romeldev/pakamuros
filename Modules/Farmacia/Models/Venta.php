<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Awobaz\Compoships\Compoships;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmPreVenta;
// use App\Traits\HasCompositePrimaryKey;
use Carbon\Carbon;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Caja\Models\Documento;
use App\SIGH\Models\Common\Servicio;

class Venta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentas";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "movNumero";

    protected $fillable = [
        "movNumero",
        "movTipo",
        "tipoVenta",
        "idPreVenta",
        "idTipoFinanciamiento",
        "idPrescriptor",
        "idTipoReceta",
        "idDiagnostico",
        "idCuentaAtencion",
        "IdServicioPaciente",
        "idFuenteFinanciamiento",
        "idPaciente",
        "FechaHoraPrescribe",
        "IdPaquete",
        "idReceta",
    ];

    protected $casts = [
        "movNumero"                 => "integer",
        "movTipo"                   => "string",
        "idPreVenta"                => "integer",
        "idTipoFinanciamiento"      => "integer",
        "idPrescriptor"             => "integer",
        "idTipoReceta"              => "integer",
        "idDiagnostico"             => "integer",
        "idCuentaAtencion"          => "integer",
        "IdServicioPaciente"        => "integer",
        "idFuenteFinanciamiento"    => "integer",
        "idPaciente"                => "integer",
        "FechaHoraPrescribe"        => "datetime",
        "IdPaquete"                 => "integer",
        "idReceta"                  => "integer",
    ];

    protected static function booted()
    {
        static::addGlobalScope('MovVenta', function ($query) {
            $query->where('movTipo', 'S');
        });
    }

    public function preventa()
    {
        return $this->belongsTo(FarmPreVenta::class, 'idPreVenta', 'idPreventa');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function movimiento(): BelongsTo
    {
        return $this->belongsTo(FarmMovimiento::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FarmMovimientoVentaDetalle::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function movDetalles()
    {
        return $this->hasMany(FarmMovimientoDetalle::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function FactBienesFinanciamientos(): HasMany
    {
        return $this->hasMany(FacturacionBienFinanciamiento::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function receta(): BelongsTo
    {
        return $this->belongsTo(RecetaFarm::class, 'idReceta', 'idReceta');
    }

    public function ordenBien()
    {
        return $this->belongsTo(FactOrdenBien::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico');
    }

    public function servicioPaciente()
    { //all
        return $this->belongsTo(Servicio::class, 'IdServicioPaciente', 'IdServicio');
    }

    public function datosAdicionales()
    {
        return $this->hasOne(VentaDatosAdicionales::class,'MovNumero', 'movNumero')->withDefault();
    }

    public function saveData($request): Venta
    {
        $this->tipoVenta = $request->TipoVenta;
        $this->idPreVenta = $request->IdPreVenta;
        $this->idTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $this->idPrescriptor = $request->IdPrescriptor;
        $this->idTipoReceta = $request->IdTipoReceta;
        $this->idDiagnostico = $request->IdDiagnostico;
        $this->idCuentaAtencion = $request->IdCuenta;
        $this->IdServicioPaciente = $request->IdServicioPaciente ?? 0;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->idPaciente = $request->IdPaciente;
        $this->FechaHoraPrescribe = $request->FechaHoraPrescribe;
        $this->IdPaquete = $request->IdPaquete;
        $this->idReceta = $request->IdReceta;

        if (isset($this->movNumero) && isset($this->movTipo)) {
            //EDIT ACTIONS

        } else {
            $this->movNumero = $request->MovNumero;
            $this->movTipo = $request->MovTipo;
        }
        $this->save();
        if ($this->idReceta && $this->Receta->EsRecetaEspecial) {
           $this->DatosAdicionales->saveData($request);
        }
        
        return $this;
    }

    public function storeVentaDetalles($detalles)
    {
        $many = [];
        foreach ($detalles as $detalle) {
            $many[] = new FarmMovimientoVentaDetalle([
                'MovNumero' => $this->movNumero,
                'MovTipo' => $this->movTipo,
                'idProducto' => $detalle['IdProducto'],
                'cantidad' => $detalle['Cantidad'],
                'precio' => $detalle['Precio'],
                'total' => $detalle['Total'],
                //
                'Lote' => $detalle['Lote'],
                'FechaVencimiento' => $detalle['FechaVencimiento'],
                'RegistroSanitario' => $detalle['RegistroSanitario'],
            ]);
        }
        $this->detalles()->saveMany($many);
    }

    public function storeFactBienesFinanciamientos($detalles)
    {
        $many = [];
        $fechaCreacion = Carbon::now();
        foreach ($detalles as $detalle) {
            $codigo = $detalle['Codigo'];
            $idTipoFinanciamiento = $this->idTipoFinanciamiento;
            $producto = CatalogoBienInsumoHosp::WhereCodigoYTipoFinanciamiento($codigo, $idTipoFinanciamiento)->first();
            if (!$producto) {
                throw new \Exception("No se encontró el producto {$codigo} para el tipo de financiamiento {$idTipoFinanciamiento}", 1);
            }
            $many[] = new FacturacionBienFinanciamiento([
                'MovNumero' => $this->movNumero,
                'MovTipo' => $this->movTipo,
                'IdProducto' => $detalle['IdProducto'],
                'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
                'idFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                'CantidadFinanciada' => $detalle['Cantidad'],
                'PrecioFinanciado' => $detalle['Precio'],
                'TotalFinanciado' => round(($detalle['Cantidad'] * $producto->PrecioUnitario), 2),
                'FechaAutoriza' => $fechaCreacion,
                'IdUsuarioAutoriza' => auth()->id(),
                //
                'Lote' => $detalle['Lote'],
                'FechaVencimiento' => $detalle['FechaVencimiento'],
                'RegistroSanitario' => $detalle['RegistroSanitario'],
            ]);
        }
        $this->FactBienesFinanciamientos()->saveMany($many);
    }

    public static function storeVentaDirecta($request): Venta
    {
        //HGJ-PENDIENTE POR IMPLEMENTAR
        // $validation = (new ConsistenciaSISRule($request->IdCuenta,$param302, $param326, $request->Detalles))->passes("ConsistenciaSIS",$request->IdCuenta);

        $tipoFinanciamiento = TipoFinanciamiento::find($request->IdTipoFinanciamiento);
        $params = $request['Parametros'];
        $param220 = $params->where('IdParametro', 220)->first()->ValorTexto; //FDIASVTA
        $detalles = $request['Detalles'];

        /*graba tabla correlativos farmTipoDocumentos*/
        $request['MovNumero'] = TipoDocumento::devuelveYActualizaCorrelativo(2);
        $request['MovTipo'] = 'S';

        /*graba tabla correlativos CajaNroDocumento (Devuelve Ticket=serie+correlativo)*/
        $IdCaja = $params->where('IdParametro', 225)->first()->ValorTexto;
        $IdTipoComprobante = $params->where('IdParametro', 226)->first()->ValorTexto;
        $documentoLocked = Documento::WhereCaja($IdCaja)->WhereTipo($IdTipoComprobante)->lockForUpdate()->first();
        $documentoLocked->incrementarNroDocumento();
        $request['DocumentoNumero'] = $documentoLocked->NroSerie . '-' . $documentoLocked->NroDocumentoFmt;

        /*graba tabla Movimientos*/
        $request['MovTipo'] = 'S';
        $request['DocumentoIdTipo'] = $params->where('IdParametro', 227)->first()->ValorTexto;
        $request['IdTipoConcepto'] = $tipoFinanciamiento->idTipoConcepto;
        $request['IdAlmacenOrigen'] = $request['IdAlmacen'];
        $request['IdAlmacenDestino'] = 0;
        $request['Total'] = collect($detalles)->sum('Total');
        $farmMov = new MovSalida();
        $farmMov->saveData($request);

        /* graba tabla MovimientosVentas */
        $farmMovVta = new Venta();
        $farmMovVta->saveData($request);

        /**graba tabla farmMovimientosDetalle,farmSaldo,farmSaldoDetalle */
        $msDetalles = $farmMov->storeMSDetalles($detalles, $param220);
        // dd($msDetalles[0]->toArray(), $detalles[1]);

        $request['GeneraPago'] = $tipoFinanciamiento->GeneraReciboPago;
        $request['EsPlanAtencion'] = false;
        if ($tipoFinanciamiento->esFuenteFinanciamiento) {
            $request['EsPlanAtencion'] = true;
        } else {
            //Servicio Social genera datos en tablas de FACTURACION
            if ($tipoFinanciamiento->IdTipoFinanciamiento == 9) {
                $request['EsPlanAtencion'] = true;
                $request['GeneraPago'] = false;
            }
        }

        if ($request['GeneraPago']) {
            $ordenBien = new FactOrdenBien();
            $request['IdEstadoFacturacion']  = 1; //registrado
            $request['IdPreventa'] = 0;
            $request['IdPuntoCarga']  = 5; //Farmacia
            $ordenBien->saveOrden($request);
        }

        /*graba tabla farmMovimientosVentasDetalle, FacturacionBienesFinanciamientos */
        $farmMovVta->storeVentaDetalles($msDetalles);

        if (!$request['GeneraPago'] && $request['EsPlanAtencion']) {
            $farmMovVta->storeFactBienesFinanciamientos($msDetalles);
        }

        /*graba tabla FacturacionBienesPagos ,solo si idtipofinanciamiento=5 (cred.hospit) */
        if ($request['GeneraPago'] && $request['EsPlanAtencion']) {
            $ordenBien->saveDetalles($msDetalles);
        }

        /** Receta automatica debb-03/04/2012 */
        if ($request['IdReceta'] > 0) {
            $receta = RecetaFarm::find($request['IdReceta']);
            $receta->idEstado = 2; //Atendido
            $receta->save();
            auditSIGH($receta, 'M', null, 'RecetaCabeceraModificar');
            $receta->saveDespacho($detalles, $request['DocumentoNumero']);
        }

        if ($request['IdCuenta'] > 0) {
            /*HGJ-PENDIENTE POR IMPLEMENTAR
            FacturacionCuentasAtencionPtosActualizar
            FuaActualizaDespachosEnFarmacia
            */
        }

        return $farmMovVta;
    }

    public static function anularVenta($request)
    {
        $mov = MovSalida::firstWhere('MovNumero', $request->MovNumero);
        if (!$mov) throw new \Exception("No se encontró el movimiento {$request->MovNumero}");
        if ($mov->idEstadoMovimiento == 0) throw new \Exception("El movimiento {$request->MovNumero} ya está anulado");
        $date = Carbon::now();

        $mov->fechaAnulacion = $date->format('Y-m-d H:i:s');
        $mov->idUsuarioAnulacion = auth()->id();
        $mov->idEstadoMovimiento = 0;
        $mov->IdMotivoAnulacion = $request->IdMotivoAnulacion;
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
        $mov->anularVentaDetalles();

        /**  Receta automatica debb-03/04/2012 */
        if ($request->IdReceta > 0) {
            RecetaFarm::revertirDespachoRecetaYDetalle($request->IdReceta, 0);
        }

        return $mov;
    }
}
