<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TiposDonante extends Model
{
    protected $table = "bs_tipos_donante";

    protected $fillable = [
        "nombre",
        "estado"
    ];

    protected $casts = [
        "req_paciente" => "boolean"
    ];
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('isActivo', function (Builder $builder) {
            $builder->where('estado', true);
        });
    }
    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre,
                'req_paciente'  => $item->req_paciente,
            ];
        });
    }
}
