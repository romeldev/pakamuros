<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelSIGH;

class EmerHosp extends ModelSIGH
{
    protected $table = 'AtencionesEmerHosp';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdcuentaatencionE',
        'IdcuentaatencionH',
    ];

    protected $casts = [
        'IdcuentaatencionE' => 'integer',
        'IdcuentaatencionH' => 'integer',
    ];

    public function getIdCuentaEmerAttribute()
    {
        return $this->IdcuentaatencionE;
    }

    public function setIdCuentaEmerAttribute($value)
    {
        $this->attributes['IdcuentaatencionE'] = $value;
    }

    public function getIdCuentaHospAttribute()
    {
        return $this->IdcuentaatencionH;
    }

    public function setIdCuentaHospAttribute($value)
    {
        $this->attributes['IdcuentaatencionH'] = $value;
    }


}