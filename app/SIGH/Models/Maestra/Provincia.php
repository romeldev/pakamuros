<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provincia extends ModelSIGH {

    protected $table = 'Provincias';
    protected $primaryKey = 'IdProvincia';

    protected $fillable = [
        'IdProvincia',
        'Nombre',
        'IdDepartamento',
        'IdReniec',
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'IdDepartamento', 'IdDepartamento');
    }

    public function distritos(): HasMany
    {
        return $this->hasMany(Distrito::class, 'IdProvincia', 'IdProvincia');
    }
}
