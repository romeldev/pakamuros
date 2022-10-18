<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class FactCatTratamientoTratamiento extends Model
{

    protected $table = "ce_odont_factcattratamiento_tratamiento";
    public $timestamps = false;

    protected $fillable = [
        "tratamiento_id",
        "factcattratamiento_id"
    ];

    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class);
    }
}
