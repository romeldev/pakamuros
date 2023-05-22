<?php

namespace Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Diagnostico;

class ComorbilidadSolicitudSalaOperacion extends Model
{
    protected $table = 'cqx_comorbilidad_solicitud_sala_operacion';
    public $timestamps = false;
    protected $fillable = [
        "diagnostico_id",
        "solicitud_id"
    ];


    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'diagnostico_id');
    }
}
