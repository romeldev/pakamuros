<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class AtencionEmerHosp extends ModelSIGH {

    protected $table = 'AtencionesEmerHosp';

    protected $primaryKey = null;

    public $incrementing = true;

    protected $fillable = [
        'IdcuentaatencionE',
        'IdcuentaatencionH',
    ];

    protected $casts = [
        'IdcuentaatencionE' => 'integer',
        'IdcuentaatencionH' => 'integer',
    ];

    public function atencionE()
    {
        return $this->belongsTo(Atencion::class, 'IdcuentaatencionE', 'IdCuentaAtencion');
    }

    public function atencionH()
    {
        return $this->belongsTo(Atencion::class, 'IdcuentaatencionH', 'IdCuentaAtencion');
    }

    public function cuentaE()
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdcuentaatencionE', 'IdCuentaAtencion');
    }

    public function cuentaH()
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdcuentaatencionH', 'IdCuentaAtencion');
    }
}
