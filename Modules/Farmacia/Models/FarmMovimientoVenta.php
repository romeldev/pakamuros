<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Awobaz\Compoships\Compoships;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmPreVenta;
use App\Traits\HasCompositePrimaryKey;

class FarmMovimientoVenta extends ModelSIGH
{
    use HasCompositePrimaryKey, Compoships;
    protected $table        = "farmMovimientoVentas";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = ["movNumero", "movTipo"];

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

    public function saveMovimiento($request) : self
    {
        $this->tipoVenta = $request->TipoVenta;
        $this->idPreVenta = $request->IdPreVenta;
        $this->idTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $this->idPrescriptor = $request->IdPrescriptor;
        $this->idTipoReceta = $request->IdTipoReceta;
        $this->idDiagnostico = $request->IdDiagnostico;
        $this->idCuentaAtencion = $request->IdCuenta;
        $this->IdServicioPaciente = $request->IdServicioPaciente;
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
        return $this;
    }
}
