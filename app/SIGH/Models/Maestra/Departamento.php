<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends ModelSIGH {

    protected $table = 'Departamentos';
    protected $primaryKey = 'IdDepartamento';

    protected $fillable = [
        'IdDepartamento',
        'Nombre',
        'idReniec',
    ];

    public function provincias(): HasMany
    {
        return $this->hasMany(Provincia::class, 'IdDepartamento', 'IdDepartamento');
    }
}
