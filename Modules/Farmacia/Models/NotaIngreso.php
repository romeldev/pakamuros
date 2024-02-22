<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

use App\Models\Facturacion\Proveedor;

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
        return $this->belongsTo(Paciente::class,'idPaciente','IdPaciente');
    }

    public function tipoCompra()
    {
        return $this->belongsTo(FarmTipoCompra::class,'idTipoCompra','idTipoCompra');
    }

    public function tipoProceso(){
        return $this->belongsTo(TipoProceso::class,'idTipoProceso','idTipoProceso');
    }

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class,['MovNumero','MovTipo'],['MovNumero','MovTipo']);
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class,'idCuentaAtencion','IdCuentaAtencion')->withDefault();
    }

    public static function store($request)
    {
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
        $notaIngreso->saveData($request);

        /**graba tabla farmMovimientosDetalle,farmSaldo,farmSaldoDetalle */
        $movIngreso->storeDetalles($detalles, $param220);
        dd($notaIngreso->toArray(), $movIngreso->toArray());
    }

    public function saveData($request){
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
        }else{
            $this->MovNumero = $request->MovNumero;
            $this->MovTipo = $request->MovTipo;
        }
        return $this->save();
    }
}
