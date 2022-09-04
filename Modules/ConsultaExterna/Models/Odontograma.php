<?php

namespace Modules\ConsultaExterna\Models;

use Illuminate\Database\Eloquent\Model;

class Odontograma extends Model
{

    protected $table = "ce_odont_tipos_raiz";
    public $timestamps = false;

    protected $fillable = [
        "activo",
        "user_id"
    ];
}
