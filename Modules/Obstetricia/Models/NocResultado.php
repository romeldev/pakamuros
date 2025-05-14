<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NocResultado extends ModelBase {

    protected $table = 'enf_noc_resultados';

    protected $primaryKey = 'IdResultado';

    public $timestamps = false;

    protected $fillable = [
        'IdClase',
        'Codigo',
        'Nombre',
    ];

    protected $casts = [
        'IdClase' => 'integer',
    ];

    public function nocClase()
    {
        return $this->belongsTo(NocClase::class, 'IdClase', 'IdClase');
    }
}

