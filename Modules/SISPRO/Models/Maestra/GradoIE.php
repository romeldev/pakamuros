<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class GradoIE extends ModelSISPRO
{
    protected $table = 'm_grados_ie';

    protected $primaryKey =  'IdGrado';

    protected $fillable = [
        'Descripcion',
        'IdNivel',
    ];

    protected $casts = [
        'IdNivel' => 'integer',
    ];

    public function nivel()
    {
        return $this->belongsTo(NivelIe::class, 'IdNivel', 'IdNivel');
    }
}
