<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provincia extends ModelSIGH {

    protected $table = 'Provincias';
    protected $primaryKey = 'IdProvincia';

    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'IdReniec',
        'CodigoEpidemio',
    ];

    protected $casts = [
        'IdDepartamento' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProvincia,
                'text'  => $item->Nombre,
                'IdDepartamento'  => $item->IdDepartamento,
            ];
        });
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'IdDepartamento', 'IdDepartamento')->withDefault();
    }

    public function distritos(): HasMany
    {
        return $this->hasMany(Distrito::class, 'IdProvincia', 'IdProvincia');
    }
}
