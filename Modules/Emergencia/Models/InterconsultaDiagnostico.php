<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\SubClasificacionDx;


class InterconsultaDiagnostico extends ModelBase {

    protected $table = "interconsulta_diagnosticos";

    protected $primaryKey = null;

    public $timestamps = false;

    public $incrementing = false;

    const TIPO_SOLICITUD = 1;
    
    const TIPO_RESPUESTA = 2;

    protected $fillable = [
        'IdInterconsulta',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'Tipo',
    ];

    protected $casts = [
        'IdInterconsulta' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'Tipo' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }
}
