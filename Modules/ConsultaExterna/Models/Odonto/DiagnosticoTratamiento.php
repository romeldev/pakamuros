<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class DiagnosticoTratamiento extends Model
{

    protected $table = "ce_odont_diagnostico_tratamiento";
    public $timestamps = false;

    protected $fillable = [
        "tratamiento_id",
        "diagnostico_id"
    ];

    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class);
    }
}
