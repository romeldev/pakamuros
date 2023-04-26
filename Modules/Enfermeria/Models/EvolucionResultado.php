<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class EvolucionResultado extends ModelBase {

    protected $table = 'enf_evoluciones_resultados';

    protected $primaryKey = 'IdEvolucionResultado';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdResultado',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdResultado' => 'integer',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function resultado()
    {
        return $this->belongsTo(NocResultado::class, 'IdResultado', 'IdResultado');
    }
}

