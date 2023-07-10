<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class FuaAtencionSmi extends ModelSISPRO {

    protected $table = 'fua_atenciones_smi';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Codigo',
        'Resultado',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer'
    ];

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('smi');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFuaAtencion);

        // 2. Código de la actividad preventiva
        $trama->setValue(2, $this->Codigo);

        // 3. Resultado del SMI
        $trama->setValue(3, $this->Resultado);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }
}
