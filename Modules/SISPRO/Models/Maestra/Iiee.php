<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Iiee extends ModelSISPRO
{
    protected $table = 'm_iiees';

    protected $primaryKey =  'IdIiee';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function getCodigoNombreAttribute()
    {
        return $this->Codigo . ' - ' . $this->Descripcion;
    }
}
