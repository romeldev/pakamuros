<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class Insumo extends ModelBase {

    protected $table = 'insumos';

    protected $primaryKey = 'IdProducto';

    public $timestamps = false;

    protected $fillable = [

    ];
}

