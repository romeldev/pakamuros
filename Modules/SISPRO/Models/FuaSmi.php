<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use Modules\SISPRO\Models\Maestra\Preventivo;

class FuaSmi extends ModelSISPRO {

    protected $table = 'fuas_smi';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'Codigo',
        'Resultado',
    ];

    protected $casts = [
        'IdFua' => 'integer'
    ];

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('smi');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFua);

        // 2. Código de la actividad preventiva
        $trama->setValue(2, $this->Codigo);

        // 3. Resultado del SMI
        $trama->setValue(3, $this->Resultado);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }

    public function getTrama()
    {
        // 1. Id de la atención a la que pertenece
        $parts[] = $this->IdFua;
        // 2. Código de la actividad preventiva
        $parts[] = $this->Codigo;
        // 3. Resultado del SMI
        $parts[] = $this->Resultado;
        
        return implode('|', $parts);
    }

    public function preventivo()
    {
        return $this->belongsTo(Preventivo::class, 'Codigo', 'Codigo')->withDefault();
    }
}
