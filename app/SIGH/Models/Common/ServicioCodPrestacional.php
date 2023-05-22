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
        'idservicio' => 'integer',
    ];

    public function getIdServicioAttribute()
    {
        return $this->attributes['idservicio'];
    }

    public function setIdServicioAttribute($value)
    {
        $this->attributes['idservicio'] = $value;
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'idservicio');
    }
}
