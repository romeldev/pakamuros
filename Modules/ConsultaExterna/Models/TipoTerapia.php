<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

class TipoTerapia extends ModelBase {

    protected $table = 'ce_tipos_terapias';

    protected $primaryKey = 'IdTipoTerapia';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function terapias()
    {
        return $this->hasMany(Terapia::class, 'IdTipoTerapia', 'IdTipoTerapia');
    }
}

