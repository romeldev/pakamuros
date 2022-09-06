<?php

namespace Modules\Hospitalizacion\Entities;

use App\Models\Diagnostico;
use Illuminate\Database\Eloquent\Model;

class HospDiagnosticoSolicitud extends Model
{
    protected $table = "hosp_diagnosticos_solicitud";
    public $timestamps = false;
    protected $fillable = [
        "diagnostico_id",
        "solicitud_id"
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'diagnostico_id');
    }

    public function solicitud()
    {
        return $this->belongsTo(HospSolicitud::class, 'solicitud_id');
    }
}
