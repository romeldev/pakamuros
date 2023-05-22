<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NandaDiagnostico extends ModelBase {

    protected $table = 'enf_nanda_diagnosticos';

    protected $primaryKey = "IdDiagnostico";

    public $timestamps = false;

    protected $fillable = [
        'IdClase',
        'Codigo',
        'Nombre',
    ];

    protected $casts = [
        'IdClase' => 'integer',
    ];

    public function nandaClase()
    {
        return $this->belongsTo(NandaClase::class, 'IdClase', 'IdClase');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }
}

