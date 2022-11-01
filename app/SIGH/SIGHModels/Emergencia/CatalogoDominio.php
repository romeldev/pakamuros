<?php

namespace App\SIGH\SIGHModels\Emergencia;

use App\Models\ModelSIGH;

class CatalogoDominio extends ModelSIGH {

    protected $table = 'enfermeria_catalogodominios';

    protected $primaryKey = 'IdDominio';

    protected $fillable = [
        'CodDominio',
        'DominioTexto',
    ];

    public function catalogoVariables()
    {
        return $this->hasMany(catalogoVariable::class, 'IdDominio', 'IdDominio');
    }
}
