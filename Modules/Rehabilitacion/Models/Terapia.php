<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;

class Terapia extends ModelBase {

    protected $table = 'reh_terapias';

    protected $primaryKey = 'IdTerapia';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function procedimientos()
    {
        return $this->hasMany(Procedimiento::class, 'IdTerapia', 'IdTerapia');
    }
}

