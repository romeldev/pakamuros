<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distrito extends ModelSIGH {

    protected $table = 'Distritos';
    protected $primaryKey = 'IdDistrito';

    protected $fillable = [
        'IdDistrito',
        'Nombre',
        'IdProvincia',
        'IdReniec',
        'nombreEncriptado',
        'CodigoDiabetes',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDistrito,
                'text'  => $item->Nombre,
                'IdProvincia'  => $item->IdProvincia,
            ];
        });
    }

    public function provincia(): BelongsTo
    {
        return $this->belongsTo(Provincia::class, 'IdProvincia', 'IdProvincia')->withDefault();
    }

    public function centrosPoblados(): HasMany
    {
        return $this->hasMany(CentroPoblado::class, 'IdDistrito', 'IdDistrito');
    }

    public function getDescripcionAttribute()
    {
        return implode(' - ', [
            $this->Nombre,
            $this->provincia->Nombre,
            $this->provincia->departamento->Nombre,
        ]);
    }

}
