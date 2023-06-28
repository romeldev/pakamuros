<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class NivelIe extends ModelSISPRO
{
    protected $table = 'm_niveles_ie';

    protected $primaryKey =  'IdNivel';

    protected $fillable = [
        'Descripcion'
    ];

    public function grados()
    {
        return $this->hasMany(GradoIE::class, 'IdNivel', 'IdNivel');
    }
}
