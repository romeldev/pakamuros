<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class EvolucionDiagnostico extends ModelBase {

    protected $table = 'enf_evoluciones_diagnosticos';

    protected $primaryKey = 'IdEvolucionDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdEvolucion',
        'IdDiagnostico',
        'Tipo',
    ];

    protected $casts = [
        'IdEvolucion' => 'integer',
        'IdDiagnostico' => 'integer',
    ];

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function diagnostico()
    {
        return $this->belongsTo(NandaDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }

}

