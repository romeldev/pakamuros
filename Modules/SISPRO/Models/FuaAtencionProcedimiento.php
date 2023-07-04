<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class FuaAtencionProcedimiento extends ModelSISPRO {

    protected $table = 'fua_atenciones_procedimientos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEjecutada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',

        // (new)
        'CodigoCPMS', //obligatorio
        'Resultado',
        'IdTipoDocProf',
        'NroDocProf',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $data = [
            $this->IdFuaAtencion,
            $this->Codigo,
            $this->CodigoCPMS,
            $this->NumeroDx,
            $this->CantidadPrescrita,
            $this->CantidadEjecutada,
            $this->Resultado,
            $this->IdTipoDocProf,
            $this->NroDocProf,
            null
        ];

        return implode('|', $data);
    }
}
