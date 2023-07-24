<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\SISPRO\Models\Maestra\Diagnostico;

class FuaAtencionInsumo extends ModelSISPRO {

    protected $table = 'fua_atenciones_insumos';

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

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'CodigoDx', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('Insumos');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFuaAtencion);

        // 2. Código del insumo
        $trama->setValue(2, $this->Codigo);

        // 3. Correlativo del diagnóstico al que pertenece
        $trama->setValue(3, $this->NumeroDx);

        // 4. Cantidad prescrita
        $trama->setValue(4, $this->CantidadPrescrita);

        // 5. Cantidad entregada
        $trama->setValue(5, $this->CantidadEntregada);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }
}
