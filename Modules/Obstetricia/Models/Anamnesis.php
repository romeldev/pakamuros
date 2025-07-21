<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Anamnesis extends ModelBase
{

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
        'IdCondicionMaterna',
        'IdAtencion'




    ];

    protected $casts = [
        'IdNota' => 'integer',
        'IdCondicionMaterna' => 'integer',
        'IdAtencion' => 'integer',
        'FechaUltimaMenstruacion' => 'datetime',
        'FechaUltimaParto' => 'datetime',
        'FechaProbableParto' => 'datetime',
        'PAP' => 'datetime',
    ];
    public function nota()
    {
        return $this->belongsTo(NotaEnfermeria::class, 'IdNota', 'IdNota')->withDefault();
    }
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function funcionesBiologicas()
    {
        return $this->belongsTo(ObsFuncionesBiologicas::class, 'IdAnamnesis', 'IdAnamnesis')->withDefault();
    }
    public function condicionMaterna()
    {
        return $this->belongsTo(ObsCondicionMaterna::class, 'IdCondicionMaterna', 'IdCondicionMaterna')->withDefault();
    }
}
