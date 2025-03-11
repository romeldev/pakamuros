<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use Modules\SISPRO\Models\Maestra\Servicio;

class FuaServicioAdicional extends ModelSISPRO {

    protected $table = 'fuas_servicios_adicionales';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'Codigo',
    ];

    protected $casts = [
        'IdFua' => 'integer'
    ];

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('ServiciosAdicionales');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFua);

        // 2. Código del servicio prestado
        $trama->setValue(2, $this->Codigo);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }

    public function getTrama()
    {
        // 1. Id de la atención a la que pertenece
        $parts[] = $this->IdFua;
        // 2. Código del servicio prestado
        $parts[] = $this->Codigo;
        
        return implode('|', $parts);
    }

    public function codigoPrestacional()
    {
        return $this->belongsTo(Servicio::class, 'Codigo', 'Codigo')->withDefault();
    }
}
