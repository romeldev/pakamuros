<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NandaDominio extends ModelBase {

    protected $table = 'enf_nanda_dominios';

    protected $primaryKey = 'IdDominio';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Descripcion',
    ];

    public function nandaClases()
    {
        return $this->hasMany(NandaClase::class, 'IdDominio', 'IdDominio');
    }
}

