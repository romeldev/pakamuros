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

    public static function make($key, $texto)
    {
        $keys = explode('.', $key);
        $keyGrupo = $keys[0]?? null;
        $keyItem = $keys[1]?? null;

        if($keyGrupo==null || $keyItem==null) {
            throw new \Exception("Error: no se proporcionó clave para grupo o item");
        }

        $grupo = ListBarGrupo::firstWhere('Clave', $keyGrupo);

        if($grupo==null){
            throw new \Exception("Error: no se encontró el grupo con clave $keyGrupo");
        }

        $item = ListBarItem::where('Clave', $keyItem)->where('IdListGrupo', $grupo->IdListGrupo)->first();

        if($item==null){
            $indice = ListBarItem::where('IdListGrupo', $grupo->IdListGrupo)->orderBy('Indice', 'desc')->first();
            $indice = $indice ? $indice->Indice : 0;

            $item = ListBarItem::create([
                'Texto' => $texto,
                'Clave' => $keyItem,
                'IdListGrupo' => $grupo->IdListGrupo,
                'Indice' => $indice + 1,
                'KeyIcon' => '',
            ]);
        }else {
            $item->Texto = $texto;
            $item->save();
        }

        return $item;
    }

    public static function remove($key)
    {
        $keys = explode('.', $key);
        $keyGrupo = $keys[0]?? null;
        $keyItem = $keys[1]?? null;

        if($keyGrupo==null || $keyItem==null) {
            throw new \Exception("Error: no se proporcionó clave para grupo o item");
        }

        $grupo = ListBarGrupo::firstWhere('Clave', $keyGrupo);

        if($grupo==null){
            throw new \Exception("Error: no se encontró el grupo con clave $keyGrupo");
        }

        $item = ListBarItem::where('Clave', $keyItem)->where('IdListGrupo', $grupo->IdListGrupo)->first();

        if($item==null){
            throw new \Exception("Error: no se encontró el item con clave $keyItem en el grupo $keyGrupo");
        }

        $item->delete();
    }
}
