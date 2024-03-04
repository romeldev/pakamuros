<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class PaqueteFua extends ModelSISPRO {

    protected $table = 'paquetes_fuas';

    protected $primaryKey =  'IdDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdPaquete',
        'IdFua',
        'Observaciones',
    ];

    protected $casts = [
        'IdPaquete' => 'integer',
        'IdFua' => 'integer',
        'Observaciones' => 'integer',
    ];

    public function fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua');
    }

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'IdPaquete', 'IdPaquete');
    }
}
