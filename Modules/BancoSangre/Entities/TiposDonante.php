<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class TiposDonante extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = "bs_tiposDonante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "tipoDonante",
        "estado"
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
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->tipoDonante
            ];
        });
    }
}
