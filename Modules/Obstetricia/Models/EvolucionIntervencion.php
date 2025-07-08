<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class EvolucionIntervencion extends ModelBase {

    protected $table = 'enf_evoluciones_intervenciones';

    protected $primaryKey = 'IdEvolucionIntervencion';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdIntervencion',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdIntervencion' => 'integer',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function intervencion()
    {
        return $this->belongsTo(NicIntervencion::class, 'IdIntervencion', 'IdIntervencion');
    }
}

