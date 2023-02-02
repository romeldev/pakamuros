<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoNumeracionHistoria extends ModelSIGH {

    protected $table = 'TiposNumeracionHistoria';

    protected $primaryKey = 'IdTipoNumeracion';

    protected $casts = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($query) {
        return $query->select('IdTipoNumeracion as value', 'Descripcion as text')->get();
    }
}
