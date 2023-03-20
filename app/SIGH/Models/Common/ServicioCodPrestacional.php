<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\TipoServicio;

class ServicioCodPrestacional extends ModelSIGH {

    protected $table = 'ServiciosCodPrestacional';

    protected $primaryKey = 'idservicio';

    protected $fillable = [
        'nombre',
        'FuaCodigoPrestacion',
    ];

    protected $casts = [

    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idservicio', 'IdServicio');
    }
}
