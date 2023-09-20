<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class BarItem extends ModelSIGH {

    protected $table = "ListBarItems";

    protected $primaryKey = 'IdListItem';

    protected $fillable = [
        'Texto',
        'Clave',
        'IdListGrupo',
        'Indice',
        'KeyIcon',
    ];

    protected $casts  = [
        'IdListGrupo' => 'integer',
    ];

    public function grupo()
    {
        return $this->belongsTo(BarGrupo::class, 'IdListGrupo', 'IdListGrupo')->withDefault();
    }
}
