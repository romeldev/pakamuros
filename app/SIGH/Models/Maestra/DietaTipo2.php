<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class DietaTipo2 extends ModelBase {

    protected $table = 'dieta_tipos2';

    protected $primaryKey = 'IdDietaTipo2';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'IdDietaTipo1',
    ];

    protected $casts = [
        'IdDietaTipo1' => 'integer',
    ];

    public function dietaTipo1()
    {
        return $this->belongsTo(DietaTipo1::class, 'IdDietaTipo1', 'IdDietaTipo1');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDietaTipo2,
                'text'  => $item->Descripcion,
                'IdDietaTipo1'  => $item->IdDietaTipo1,
            ];
        });
    }
}
