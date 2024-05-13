<?php

namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class Rol extends ModelSIGH
{
    protected $table = 'Roles';
    protected $primaryKey = 'IdRol';

    const ID_ADMINISTRADOR = 1;
    public function items()
    {
        return $this->belongsToMany(ListItem::class, 'RolesItems', 'IdRol', 'IdListItem')
            ->withPivot(['Agregar', 'Modificar', 'Eliminar', 'Consultar']);
    }

    public function permisos(){
        return $this->belongsToMany(Permiso::class, 'RolesPermisos', 'IdRol', 'IdPermiso');
    }

    public function reportes(){
        return $this->belongsToMany(Reporte::class, 'RolesReportes', 'IdRol', 'IdReporte');
    }
}
