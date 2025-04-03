<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TipoIntrumentoQuirurgico extends ModelBase {

    protected $table = 'cqx_tipos_instrumentos';

    protected $primaryKey = 'IdTipoInatrumento';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
      
    ];

    protected $casts = [
    ];



}
