<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class FbValor extends ModelBase
{
    protected $table = 'FbValores';

    protected $primaryKey = 'Id';

    public $incrementing = false;

    protected $fillable = [
        'IdFuncionBiologica',
        'IdFbCategoria',
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'IdFuncionBiologica' => 'integer',
        'IdFbCategoria' => 'integer',
        'Activo' => 'boolean',
    ];

    public function funcionBiologica()
    {
        return $this->belongsTo(FuncionBiologica::class, 'IdFuncionBiologica', 'Id');
    }

    public function categoria()
    {
        return $this->belongsTo(FbCategoria::class, 'IdFbCategoria', 'Id');
    }

}