<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class CategoriaEstablecimiento extends ModelSIGH {

    protected $table = 'CategoriaEstablecimiento';

    protected $primaryKey = 'Idcategoria';

    protected $fillable = [
        'Codigo',
        'Nombre',
    ];
}
