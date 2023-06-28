<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoDocumento extends ModelSISPRO
{
    protected $table = 'm_tipos_documentos';

    protected $primaryKey =  'IdTipoDocumento';

    protected $fillable = [
        'Descripcion'
    ];
}
