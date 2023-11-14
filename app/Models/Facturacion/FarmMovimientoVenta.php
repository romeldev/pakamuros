<?php

namespace App\Models\Facturacion;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use Awobaz\Compoships\Compoships;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmPreVenta;

class FarmMovimientoVenta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentas";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "movNumero";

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
        return $this->belongsTo(FarmPreVenta::class, 'idPreVenta', 'idPreVenta');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function movimiento(): BelongsTo
    {
        return $this->belongsTo(FarmMovimiento::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function tipoFinanciamiento(){
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }
}
