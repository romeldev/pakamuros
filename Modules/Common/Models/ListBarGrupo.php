<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class ListBarGrupo extends ModelSIGH
{
    protected $table = 'ListBarGrupos';
    
    protected $primaryKey = 'IdListGrupo';

    protected $fillable = [
        'IdListGrupo',
        'Texto',
        'Clave',
        'Indice',
    ];

    protected $casts = [
        'Indice' => 'integer',
    ];

    public static function findByKey($key)
    {
        return static::where('Clave', $key)->first();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdListItem,
                'text'  => $item->Texto
            ];
        });
    }

    public function listBarItems()
    {
        return $this->hasMany(ListBarItem::class, 'IdListGrupo', 'IdListGrupo');
    }
}
