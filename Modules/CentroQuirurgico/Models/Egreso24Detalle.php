<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Egreso24Detalle extends ModelBase {

    protected $table = 'EnfEgresos24Detalles';

    protected $primaryKey = 'IdDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdEgreso',
        'Codigo',
        'Descripcion',
        'Valor',
    ];

    protected $casts = [
        'IdEgreso' => 'integer',
        'CodParametro' => 'string',
    ];

    public function egreso()
    {
        return $this->belongsTo(Egreso24::class, 'IdEgreso', 'IdEgreso');
    }

    // public function parametro()
    // {
    //     return $this->belongsTo(BalanceHidricoParametro::class, 'Codigo', 'Codigo');
    // }
}
