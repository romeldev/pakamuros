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

    public function tipoFinanciamiento(){
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function fuenteFinanciamiento(){
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function atencion() : BelongsTo
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }
}
