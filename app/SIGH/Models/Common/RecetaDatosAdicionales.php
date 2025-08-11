<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class RecetaDatosAdicionales extends ModelSIGH {

    protected $table = 'RecetaDatosAdicionales';

    protected $primaryKey = 'IdReceta';

    public $incrementing = false;

    protected $fillable = [
        'IdTipoDocumento',
        'NroDocumento',
        'ApellidosNombre',
        'Direccion'
    ];

    protected $casts = [
        'IdTipoDocumento' => 'integer',
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'IdReceta', 'idReceta');
    }

}
