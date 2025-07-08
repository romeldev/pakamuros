<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\AtencionNacimiento;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class DiagnosticoMuerteFetal extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfDiagnosticosMuerteFetal';

    protected $primaryKey = 'Id';

    public $timestamps = false;
    

    protected $fillable = [
        'IdNacimiento',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'IdOrdenDx'
    ];

    protected $casts = [
        'IdNacimiento' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdSubclasificacionDx' => 'integer',
        'IdOrdenDx' => 'integer',
    ];

    public function nacimiento(){
        return $this->belongsTo(AtencionNacimiento::class, 'IdNacimiento');
    }

    public function diagnostico(){
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico');
    }

    public function subClasificacionDx(){
        return $this->belongsTo(SubClasificacionDx::class,'IdSubclasificacionDx');
    }

    public function ordenDx()
    {
        return $this->belongsTo(OrdenDx::class, 'IdOrdenDx');
    }

}

