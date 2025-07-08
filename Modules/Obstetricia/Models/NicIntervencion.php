<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NicIntervencion extends ModelBase {

    protected $table = 'enf_nic_intervenciones';

    protected $primaryKey = 'IdIntervencion';

    public $timestamps = false;

    protected $fillable = [
        'IdClase',
        'Codigo',
        'Nombre',
    ];

    protected $casts = [
        'IdClase' => 'integer',
    ];

    public function nicClase()
    {
        return $this->belongsTo(NicClase::class, 'IdClase', 'IdClase');
    }
}
