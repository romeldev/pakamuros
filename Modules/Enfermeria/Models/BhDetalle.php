<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class BhDetalle extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBhDetalle';

    protected $primaryKey = 'IdBhDetalle';

    public $timestamps = false;
    

    protected $fillable = [
        'IdBalanceHidrico',
        'IdParametro',
        'Descripcion',
        'Valor',
        'Turno',
        'Fecha',
        'IdUsuario'
    ];

    protected $casts = [
        'IdBalanceHidrico' => 'integer',
        'IdParametro' => 'integer',
        'Descripcion' => 'string',
        'Fecha' => 'datetime',
        'IdUsuario' => 'integer',
    ];

}

