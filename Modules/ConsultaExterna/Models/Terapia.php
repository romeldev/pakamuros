<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

class Terapia extends ModelBase {

    protected $table = 'ce_terapias';

    protected $primaryKey = 'IdTerapia';

    public $timestamps = false;

    protected $fillable = [
        'IdTipoTerapia',
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoTerapia' => 'integer',
    ];

    public function tipoTerapia()
    {
        return $this->belongsTo(TipoTerapia::class, 'IdTipoTerapia', 'IdTipoTerapia');
    }
}

