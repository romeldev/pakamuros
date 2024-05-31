<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\SISPRO\Models\Maestra\Diagnostico;
use Modules\SISPRO\Models\Maestra\Medicamento;

class FuaMedicamento extends ModelSISPRO {

    protected $table = 'fuas_medicamentos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEntregada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',
    ];

    protected $casts = [
        'IdFua' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'CodigoDx', 'Codigo')->withDefault();
    }

    // public function producto()
    // {
    //     return $this->belongsTo(CatalogoBienInsumo::class, 'Codigo', 'Codigo')->withDefault();
    // }
    public function producto()
    {
        return $this->belongsTo(Medicamento::class, 'Codigo', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('Medicamentos');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFua);

        // 2. Código del medicamento
        $trama->setValue(2, $this->Codigo);

        // 3. Correlativo del diagnóstico al que pertenece
        $trama->setValue(3, $this->NumeroDx);

        // 4. Cantidad prescrita
        $trama->setValue(4, $this->CantidadPrescrita);

        // 5. Cantidad entregada
        $trama->setValue(5, $this->CantidadEntregada);

        // 6. Fecha de petitorio
        $trama->setValue(6, null);

        // 7. Número de documento de petitorio
        $trama->setValue(7, null);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }

    public function getTrama()
    {
        // 1. Id de la atención a la que pertenece
        $parts[] = $this->IdFua;
        // 2. Código del medicamento
        $parts[] = $this->Codigo;
        // 3. Correlativo del diagnóstico al que pertenece
        $parts[] = $this->NumeroDx;
        // 4. Cantidad prescrita
        $parts[] = $this->CantidadPrescrita;
        // 5. Cantidad entregada
        $parts[] = $this->CantidadEntregada;
        // 6. Fecha de petitorio
        $parts[] = null;
        // 7. Número de documento de petitorio
        $parts[] = null;

        return implode('|', $parts);
    }
}
