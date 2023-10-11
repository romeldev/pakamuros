<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class AtencionDatosAdicionalesAlta extends ModelSIGH {

    protected $table = 'AtencionesDatosAdicionalesAlta';

    protected $primaryKey = 'IdAtencion';

    public $incrementing = false;

    protected $fillable = [
        'Pronostico',
        'RecomendacionesyTratamiento',
        'EnfermedadActual',
        'NroActaDef',
        'ProcQuirurgicos',
    ];
}
