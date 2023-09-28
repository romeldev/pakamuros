<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Udr extends ModelSISPRO
{
    protected $table = 'm_udrs';

    protected $primaryKey =  'IdUdr';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion',
        'IdDisa',
    ];

    public function disa()
    {
        return $this->belongsTo(Disa::class, 'IdDisa', 'IdDisa');
    }
}
