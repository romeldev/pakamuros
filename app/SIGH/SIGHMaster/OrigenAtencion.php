<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrigenAtencion extends ModelSIGH {

    protected $table = 'TiposOrigenAtencion';

    protected $primaryKey = 'IdOrigenAtencion';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdTipoServicio',
        'TipoServicioHosp',
        'id_origenAseguradoSIS',
    ];
}
