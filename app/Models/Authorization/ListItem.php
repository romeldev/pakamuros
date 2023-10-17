<?php

namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class ListItem extends ModelSIGH
{
    protected $table = 'ListBarItems';
    protected $primaryKey = 'IdListItem';
    protected $autoincrement = false;

    protected $fillable = [
        'IdListItem',
        'Texto',
        'Clave',
        'IdListGrupo',
        'Indice',
        'KeyIcon'
    ];

    public static function createRecord(array $data): Self
    {
        $record =  new Self();
        $record->IdListItem = ((int)Self::max('IdListItem')) + 1;
        $record->Texto = $data['Texto'];
        $record->Clave = $data['Clave'];
        $record->IdListGrupo = $data['IdListGrupo'];
        $record->Indice = $data['Indice'];
        $record->KeyIcon = $data['KeyIcon'];
        $record->save();
        return $record;
    }
}
