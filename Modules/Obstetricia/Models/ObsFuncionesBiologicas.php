<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class ObsFuncionesBiologicas extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsFuncionesBiologicas';

    protected $primaryKey = 'IdFuncionesBiologicas';

    public $timestamps = false;


    protected $fillable = [
        'IdAnamnesis',
        'Apetito',
        'Sed',
        'Sueño',
        'Orina',
        'Deposiciones',
        'PesoFetal',

    ];

    protected $casts = [
        'IdAnamnesis' => 'integer',

    ];

    public function anamnesis()
    {
        return $this->belongsTo(Anamnesis::class, 'IdAnamnesis', 'IdAnamnesis');
    }
    
}
