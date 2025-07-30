<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NicCampo extends ModelBase {

    protected $table = 'enf_nic_campos';

    protected $primaryKey = 'IdCampo';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Descripcion',
    ];

    protected $casts = [
        'IdCampo' => 'integer',
    ];

    public function nicClases()
    {
        return $this->hasMany(NicClase::class, 'IdCampo', 'IdCampo');
    }
}
