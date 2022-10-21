<?php

namespace Modules\ConsultaExterna\Models;

use Illuminate\Database\Eloquent\Model;

class Diente extends Model
{

    protected $table = "ce_odont_dientes";
    
    public $timestamps = false;

    protected $fillable = [
        "odontograma_id",
        "numero_diente",
        "tipo_raiz_id",
        "tipo_oclusal_id",
    ];
}
