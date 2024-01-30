<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaTratamiento extends ModelBase {

    protected $table = 'RefReferenciasTratamientos';

    protected $primaryKey = 'IdReferenciaTratamiento';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'Codigo',
        'Cantidad',
        'Frecuencia',
        'Periodo',
        'IdUnidadTiempo',
        'CodigoDx',
        'NumeroDx',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
        'Cantidad' => 'integer',
        'Periodo' => 'integer',
        'IdUnidadTiempo' => 'integer',
        'NumeroDx' => 'integer',
    ];

    public function medicamento()
    {
        return $this->hasOne(CatalogoMedicamento::class, 'Codigo', 'Codigo')->withDefault();
    }
}

