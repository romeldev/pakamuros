<?php

namespace App\Models\Facturacion;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Modules\Caja\Models\FarmPreVenta;

class FarmMovimientoVenta extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoVentas";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";

    protected $casts = [
        "MovNumero" => "integer",
        "MovTipo" => "string",
        "idPreVenta" => "integer",
        "idTipoFinanciamiento" => "integer",
        "idPrescriptor" => "integer",
        "idTipoReceta" => "integer",
        "idDiagnostico" => "integer",
        "idCuentaAtencion" => "integer",
        "IdServicioPaciente" => "integer",
        "idFuentesFinanciamiento" => "integer",
        "idPaciente" => "integer",
        "FechaHoraPrescribe" => "datetime",
        "IdPaquete" => "integer",
        "idReceta" => "integer",
    ];


    public function preventa()
    {
        return $this->belongsTo(FarmPreVenta::class, 'idPreVenta', 'idPreVenta');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }
}
