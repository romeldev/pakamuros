<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaProcedimiento extends ModelBase {

    protected $table = 'RefReferenciasProcedimientos';

    protected $primaryKey = 'IdReferenciaProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'Codigo',
        'Grupo',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
    ];

    public function servicio()
    {
        return $this->hasOne(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }
}

