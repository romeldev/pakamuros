<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Anamnesis extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsAnamnesis';

    protected $primaryKey = 'IdAnamnesis';

    public $timestamps = false;
    

    protected $fillable = [
        'IdNota',
        'FechaUltimaMenstruacion',
        'EdadGestacionalSemanas',
        'EdadGestacionalDias',
        'FechaProbableParto',
        'NroPartos',
        'NroCesareas',
        'NroAPN',
        'Establecimiento',
        'MotivoIngreso',
        'AntecedentesObstetricosImportantes',
        'AlergiaMedicamentos',
        'AntecedentesPatologicos',
        'G',
        'Paridad',
        'NroCesarea',
        'Menarquia',
        'RC',
        'Dispareunia',
        'Dismenorrea',
        'PAP',
        'EvolucionObstetrica',
        'CondicionMaterna',
        'FechaUltimaParto',
        'DescripcionPAP',



   
    ];

    protected $casts = [
        'IdNota' => 'integer',
        'FechaUltimaMenstruacion' => 'datetime',
        'FechaUltimaParto' => 'datetime',
        'FechaProbableParto' =>'datetime',
        'PAP' =>'datetime',
    ];
       public function nota()
    {
        return $this->belongsTo(NotaEnfermeria::class, 'IdNota', 'IdNota')->withDefault();
    }

   

    
   
}

