<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class AdmisionDiagnostico extends ModelBase {

    protected $table = 'AdmisionDiagnosticos';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdDiagnostico',
        'IdClasificacionDx',
        'IdSubclasificacionDx',
        'Tipo'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdClasificacionDx' => 'integer',
        'IdSubclasificacionDx' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDx()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubclasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function clasificacionDx()
    {
        return $this->belongsTo(ClasificacionDx::class, 'IdClasificacionDx', 'IdClasificacionDx')->withDefault();
    }

    
}
