<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NocDominio extends ModelBase {

    protected $table = 'enf_noc_dominios';

    protected $primaryKey = 'IdDominio';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Descripcion',
    ];

    public function nocClases()
    {
        return $this->hasMany(NocClase::class, 'IdDominio', 'IdDominio');
    }
}

