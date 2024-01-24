<?php

namespace Modules\General\Models;

use App\Models\ModelBase;

class TareaProgramadaDetalle extends ModelBase {

    protected $table = 'TareasProgramadasDetalles';
    protected $primaryKey = 'IdTareaProgramada';
    public $timestamps = false;

    protected $fillable = [
        'IdTareaProgramada',
        'Output'
    ];

    protected $casts = [
        'IdTareaProgramada' => 'integer',
    ];

}
