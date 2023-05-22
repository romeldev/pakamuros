<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class DietaConsistencia extends ModelBase {

    protected $table = 'dieta_consistencias';

    protected $primaryKey = 'IdDietaConsistencia';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function dietaTipos1()
    {
        return $this->hasMany(DietaTipo1::class, 'IdDietaConsistencia', 'IdDietaConsistencia');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDietaConsistencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
