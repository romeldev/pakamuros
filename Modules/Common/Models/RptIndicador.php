<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class RptIndicador extends ModelBase
{
    protected $table = 'RptIndicadores';
    protected $primaryKey = 'IdIndicador';

    protected $fillable = [
        'IdIndicador',
        'IdTipoIndicador',
        'Descripcion',
        'html'
    ];

    public function tipo(){
        return $this->belongsTo(RptTipoIndicador::class, 'IdTipoIndicador');
    }

}
