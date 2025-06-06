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


    public static function make(string $key, string $text, int $index = 0) : ListBarGrupo
    {
        $exists = static::findByKey($key);
        if($exists) {
            throw new \Exception("El grupo de permiso con clave '{$key}' ya existe.");
        }

        if($index === 0 || $index < 0) {
            $index = static::max('Indice');
            if($index === null) {
                $index = 1;
            } else {
                $index++;
            }
        }

        $idGrupo = static::max('IdListGrupo');
        $idGrupo = $idGrupo ? $idGrupo + 1 : 1;

        return static::create([
            'IdListGrupo' => $idGrupo,
            'Clave' => $key,
            'Texto' => $text,
            'Indice' => $index,
        ]);
    }

    public static function remove(string $key) : bool
    {
        $grupo = static::findByKey($key);

        if(!$grupo) {
            return false;
        }

        return $grupo->delete();
    }
}
