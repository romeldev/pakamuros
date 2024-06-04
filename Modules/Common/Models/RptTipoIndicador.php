<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;


class RptTipoIndicador extends ModelBase
{
    protected $table = 'RptTiposIndicadores';
    protected $primaryKey = 'IdTipoIndicador';

    protected $fillable = [
        'Descripcion',
    ];

}
