<?php

namespace Modules\Hospitalizacion\Entities;

use App\Models\Diagnostico;
use Illuminate\Database\Eloquent\Model;

class HospDiagnosticoOrden extends Model
{
    protected $table = "hosp_diagnostico_orden";
    public $timestamps = false;
    protected $fillable = [
        "diagnostico_id",
        "orden_id"
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'diagnostico_id');
    }

    public function orden()
    {
        return $this->belongsTo(HospOrden::class, 'orden_id');
    }
}
