<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class RolPermiso extends ModelSIGH
{

    protected $table = "RolesPermisos";
    protected $primaryKey = 'IdRolPermiso';
    public $timestamps = false;

    public function permiso()
    {
        return $this->belongsTo(Permiso::class, 'IdPermiso');
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'IdRol');
    }
}
