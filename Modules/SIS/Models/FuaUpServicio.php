<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaUpServicio extends ModelEXT {

    protected $table = 'SisFuaUPServicios';

    protected $primaryKey =  'id';

    public $incrementing = false;

    protected $fillable = [
        'UPS',
        'descripcion',
    ];

    protected $casts = [

    ];
}
