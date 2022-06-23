<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    public $timestamps = false;
    protected $table = 'Distritos';
    protected $primaryKey = 'IdDistrito';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDistrito,
                'text'   => $item->Nombre,
                'idReniec'   => $item->IdReniec,
            ];
        });
    }

    public function provincia()
    {
        return $this->belongsTo(Provincia::class,'IdProvincia');
    }
}
