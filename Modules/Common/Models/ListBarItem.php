<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class ListBarItem extends ModelSIGH
{
    protected $table = 'ListBarItems';
    
    protected $primaryKey = 'IdListItem';

    protected $fillable = [
        'Texto',
        'Clave',
        'IdListGrupo',
        'Indice',
        'KeyIcon',
    ];

    protected $casts = [
        'IdListGrupo' => 'integer',
        'Indice' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdListItem,
                'text'  => $item->Texto
            ];
        });
    }

    public function listBarGrupo()
    {
        return $this->belongsTo(ListBarGrupo::class, 'IdListGrupo', 'IdListGrupo');
    }
}
