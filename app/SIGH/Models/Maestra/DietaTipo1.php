<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class DietaTipo1 extends ModelBase {

    protected $table = 'dieta_tipos1';

    protected $primaryKey = 'IdDietaTipo1';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'IdDietaConsistencia',
    ];

    protected $casts = [
        'IdDietaConsistencia' => 'integer',
    ];

    public function dietaConsistencia()
    {
        return $this->belongsTo(DietaConsistencia::class, 'IdDietaConsistencia', 'IdDietaConsistencia');
    }

    public function dietatipos2()
    {
        return $this->hasMany(DietaTipo2::class, 'IdDietaTipo1', 'IdDietaTipo1');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDietaTipo1,
                'text'  => $item->Descripcion,
                'IdDietaConsistencia'  => $item->IdDietaConsistencia,
            ];
        });
    }
}
