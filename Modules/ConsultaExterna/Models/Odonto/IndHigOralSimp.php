<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class IndHigOralSimp extends Model
{

    protected $table = "ce_odont_indices_higiene_oral_simpl";
    public $timestamps = false;

    protected $fillable = [
        "plantilla_id",
        "riesgo_caries_id",
        "resultado"
    ];

    public function plantilla()
    {
        return $this->belongsTo(PlantillaIndHigOralSimp::class, 'plantilla_id');
    }
}
