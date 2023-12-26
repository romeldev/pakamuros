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
        //validate IdCuenta
        $params = Parametros::whereIn('IdParametro', [302, 326])->get();
        $param302 = $params->where('IdParametro', 302)->first()->ValorTexto;
        $param326 = $params->where('IdParametro', 326)->first()->ValorTexto;
        //pendiente de implementar
        // $validation = (new ConsistenciaSISRule($request->IdCuenta,$param302, $param326, $request->Detalles))->passes("ConsistenciaSIS",$request->IdCuenta);
        // DD($validation);
        $request->IdTipoConcepto = TipoFinanciamiento::find($request->IdTipoFinanciamiento)->idTipoConcepto;
        $request->IdAlmacenOrigen = $request->IdAlmacen;
        $request->IdAlmacenDestino = 0;
        $request->MovNumero = TipoDocumento::devuelveYActualizaCorrelativo(2);
        $request->MovTipo = 'S';
        $request->Total = $request->Detalles->sum('Total');

        $params = Parametros::whereIn('IdParametro', [225, 226, 227])->get();
        $IdCaja = $params->where('IdParametro', 225)->first()->ValorTexto;
        $IdTipoComprobante = $params->where('IdParametro', 226)->first()->ValorTexto;
        $request->DocumentoIdtipo = $params->where('IdParametro', 227)->first()->ValorTexto;

        $documentoLocked = Documento::WhereCaja($IdCaja)->WhereTipo($IdTipoComprobante)->lockForUpdate()->first();
        $newNroDocumento = $documentoLocked->NroDocumento + 1;
        $documentoLocked->actualizarNroDocumento($newNroDocumento);
        $request->NroSerie = $documentoLocked->NroSerie;
        $request->NroDocumento = cajaDocNumeroFormat($newNroDocumento);


        dd($documentoLocked->toArray(), $IdCaja, $IdTipoComprobante);
        $farmMov = new FarmMovimiento();
        $farmMov->saveVentaDirecta($request);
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
}
