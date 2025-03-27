<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class FuncionBiologica extends ModelBase
{
    protected $table = 'FuncionesBiologicas';

    protected $primaryKey = 'Id';

    public $incrementing = false;

    protected $fillable = [
        'Descripcion',
        'Value',
        'Multiple',
        'TieneValores',
        'Activo',
    ];

    protected $casts = [
        'Multiple' => 'boolean',
        'TieneValores' => 'boolean',
        'Activo' => 'boolean',
    ];

    public function valores()
    {
        return $this->hasMany(FbValor::class, 'IdFuncionBiologica','Id');
    }

}