<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends ModelSIGH {

    protected $table = 'Departamentos';
    protected $primaryKey = 'IdDepartamento';

    protected $fillable = [
        'IdDepartamento',
        'Nombre',
        'idReniec',
        'CodigoEpidemio',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDepartamento,
                'text'  => $item->Nombre,
            ];
        });
    }

    public function provincias(): HasMany
    {
        return $this->hasMany(Provincia::class, 'IdDepartamento', 'IdDepartamento');
    }
}
