<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    public $timestamps = false;
    protected $table = 'Provincias';
    protected $primaryKey = 'IdProvincia';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdProvincia,
                'text'   => $item->Nombre,
                'idReniec'   => $item->IdReniec,
            ];
        });
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class,'IdDepartamento');
    }
}
