<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class FuaAtencionMedicamento extends ModelSISPRO {

    protected $table = 'fua_atenciones_medicamentos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEntregada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'Codigo', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $data = [
            $this->IdFuaAtencion,
            $this->Codigo,
            $this->NumeroDx,
            $this->CantidadPrescrita,
            $this->CantidadEntregada,
        ];

        return implode('|', $data);
    }
}
