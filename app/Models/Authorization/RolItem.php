<?php

namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class RolItem extends ModelSIGH
{
    protected $table = 'RolesItems';
    protected $primaryKey = 'IdRolItem';

    protected $fillable = [
        'IdRol',
        'IdListItem',
        'Agregar',
        'Modificar',
        'Eliminar',
        'Consultar',
    ];

    protected $casts = [
        'Agregar' => 'boolean',
        'Modificar' => 'boolean',
        'Eliminar' => 'boolean',
        'Consultar' => 'boolean',
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'IdRol');
    }

    public function item()
    {
        return $this->belongsTo(ListItem::class, 'IdListItem');
    }
}
