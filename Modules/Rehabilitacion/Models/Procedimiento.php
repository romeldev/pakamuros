<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;

class Procedimiento extends ModelBase {

    protected $table = 'reh_procedimientos';

    protected $primaryKey = 'IdProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdTerapia',
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [
        'IdTerapia' => 'integer',
    ];

    public function terapia()
    {
        return $this->belongsTo(Terapia::class, 'IdTerapia', 'IdTerapia');
    }
}

