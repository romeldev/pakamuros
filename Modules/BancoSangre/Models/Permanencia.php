<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Permanencia extends Model
{
    protected $table = "bs_permanencias";
    public $timestamps = false;

    protected static function booted()
    {
        static::addGlobalScope('isActivo', function (Builder $builder) {
            $builder->where('estado', true);
        });
    }
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
    }
}
