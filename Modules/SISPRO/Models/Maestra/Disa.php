<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Disa extends ModelSISPRO
{
    protected $table = 'm_disas';

    protected $primaryKey =  'IdDisa';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion'
    ];

    public function udrs()
    {
        return $this->hasMany(Udr::class, 'IdDisa', 'IdDisa');
    }
}
