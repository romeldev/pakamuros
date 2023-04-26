<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NicClase extends ModelBase {

    protected $table = 'enf_nic_clases';

    protected $primaryKey = 'IdClase';

    public $timestamps = false;

    protected $fillable = [
        'IdCampo',
        'Nombre',
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [
        'IdCampo' => 'integer',
    ];

    public function nicIntervenciones()
    {
        return $this->hasMany(NicIntervencion::class, 'IdClase', 'IdClase');
    }

    public function nicCampo()
    {
        return $this->belongsTo(NicCampo::class, 'IdCampo', 'IdCampo');
    }
}
