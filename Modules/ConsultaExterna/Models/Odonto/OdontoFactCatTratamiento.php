<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Diagnostico;
use Illuminate\Database\Eloquent\Model;

class OdontoFactCatTratamiento extends Model
{

    protected $table = "ce_odont_factcattratamientos";
    public $timestamps = false;

    protected $fillable = [
        "tratamiento_id",
        "evaluacion_id",
        "diagnostico_id",
        "factcattratamiento_id"
    ];

    public $casts = [
        "tratamiento_id" => "integer",
        "evaluacion_id" => "integer",
        "diagnostico_id" => "integer",
        "factcattratamiento_id" => "integer"
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'diagnostico_id','IdDiagnostico');
    }

    public function factcattratamiento()
    {
        return $this->belongsTo(FactCatalogoServicios::class, 'factcattratamiento_id','IdProducto');
    }

}
