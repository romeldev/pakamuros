<?php

namespace App\Models\Authorization;

use App\Models\ModelSIGH;

class UsuarioRol extends ModelSIGH
{
    protected $table = 'UsuariosRoles';
    protected $primaryKey = 'IdUsuarioRol';
}
