<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class BarGrupo extends ModelSIGH {

    protected $table = "ListBarGrupos";

    protected $primaryKey = 'IdListGrupo';

    protected $fillable = [
        'Texto',
        'Clave',
        'Indice',
    ];

    protected $casts  = [
        'Indice' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(BarItem::class, 'IdListGrupo', 'IdListGrupo');
    }
}
