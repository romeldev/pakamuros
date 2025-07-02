<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmTipoConcepto;
use App\Traits\HasCompositePrimaryKey;
use App\Models\Farmacia\FarmAlmacen;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use App\Models\ModelSIGH;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Farmacia\Models\EstadoMovimiento;
use Modules\Farmacia\Models\TipoDocumento;
use App\User;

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
        "idEstadoMovimiento",
        "LockWeb",
        "IdEstadoRecepcion",
        "MotivoRechazo",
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
        "IdEstadoRecepcion" => "integer",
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

    public function scopeWhereNroDocumento($query, $nroDocumento)
    {
        $value = trim($nroDocumento);
        if (esEntero($nroDocumento)) {
            $value = (int) $nroDocumento;
            return $query->where(DB::raw("TRY_CAST(DocumentoNumero AS BIGINT)"), $value);
        } else {
            return $query->where(DB::raw("RTRIM(LTRIM(DocumentoNumero))"), $value)
                ->whereNotNull('DocumentoNumero');
        }
    }

    public function scopeWhereAlmacenId($query, $almacenId)
    {
        $query->where(function ($q) use ($almacenId) {
            $q->where(function ($q) use ($almacenId) {
                $q->where('MovTipo', 'E')
                    ->where('idAlmacenDestino', $almacenId);
            })->orWhere(function ($q) use ($almacenId) {
                $q->where('MovTipo', 'S')
                    ->where('idAlmacenOrigen', $almacenId);
            });
        });
    }

    public function scopeWhereEsActivo($query)
    {
        return $query->where('idEstadoMovimiento', 1);
    }

    public function detalles()
    {
        return $this->hasMany(FarmMovimientoDetalle::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function notaIngreso()
    {
        return $this->belongsTo(NotaIngreso::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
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

    public function ordenBien()
    {
        return $this->belongsTo(FactOrdenBien::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function documentoView()
    {
        return $this->hasOne(MovDocumentoView::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo'])->withDefault();
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function donacion()
    {
        return $this->hasOne(Donacion::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function estadoRecepcion()
    {
        return $this->belongsTo(EstadoRecepcion::class,  'IdEstadoRecepcion', 'IdEstado')->withDefault();
    }

    public function getAuditTablaAttribute()
    {
        return "FarmMovimiento/$this->MovTipo/$this->MovNumero";
    }

    public function saveData($request)
    {
        $action = 'A';
        $this->idAlmacenOrigen = $request['IdAlmacenOrigen'];
        $this->idAlmacenDestino = $request['IdAlmacenDestino'];
        $this->idTipoConcepto = $request['IdTipoConcepto'];
        $this->DocumentoIdtipo = $request['DocumentoIdTipo'];
        $this->DocumentoNumero = $request['DocumentoNumero'];
        $this->Observaciones = $request['Observaciones'];
        $this->Total = $request['Total'];
        $this->LockWeb = 1;
        $this->IdEstadoRecepcion = $request['IdEstadoRecepcion'];
        $this->MotivoRechazo = $request['MotivoRechazo'];

        if (isset($this->MovNumero) && isset($this->MovTipo)) {
            //EDIT ACTIONS
            $action = 'M';
            $this->idEstadoMovimiento = $request['IdEstadoMovimiento'];
            $this->idMotivoAnulacion = $request['IdMotivoAnulacion'];
            $this->fechaAnulacion = $request['FechaAnulacion'];
            $this->idUsuarioAnulacion = $request['IdUsuarioAnulacion'];
            if (isset($request['IdUsuarioAnulacion'])) {
                $action = 'E';
            }
        } else {
            $this->MovNumero = $request['MovNumero'];
            $this->MovTipo = $request['MovTipo'];
            $this->fechaCreacion = Carbon::now()->format('Y-m-d H:i:s');
            $this->idUsuario = auth()->id();
            $this->idEstadoMovimiento = 1;
        }
        $this->save();
        auditSIGH($this->AuditTabla, $action, 0);
        return $this;
    }
}
