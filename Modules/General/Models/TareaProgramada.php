<?php

namespace Modules\General\Models;

use App\Models\ModelBase;

class TareaProgramada extends ModelBase {

    protected $table = 'TareasProgramadas';
    protected $primaryKey = 'IdTareaProgramada';

    protected $fillable = [
        'Class',
        'TiempoEjecucion',
        'Output'
    ];

    public function detalles() {
        return $this->hasMany(TareaProgramadaDetalle::class, 'IdTareaProgramada');
    }
}
