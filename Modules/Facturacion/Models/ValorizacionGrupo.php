<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class ValorizacionGrupo extends ModelSIGH {

    protected $table = 'FactValorizacionGrupos';

    protected $primaryKey = 'IdGrupo';

    protected $fillable = [
        'IdValorizacion',
        'Orden',
        'Descripcion',
    ];

    protected $casts = [
        'IdValorizacion' => 'integer',
        'Orden' => 'integer',
        'Descripcion' => 'string',
    ];

    public function Valorizacion()
    {
        return $this->belongsTo(Valorizacion::class, 'IdValorizacion');
    }

    public function ValorizacionDetalles()
    {
        return $this->hasMany(ValorizacionDetalle::class, 'IdGrupo');
    }
}
