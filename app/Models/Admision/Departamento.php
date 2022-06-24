<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    public $timestamps = false;
    protected $table = 'Departamentos';
    protected $primaryKey = 'IdDepartamento';
    protected $connection = 'sqlsrv_sigh';



    public static function findByIdReniec(string $idReniec)
    {
        return self::where('idReniec', $idReniec)->first();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Nombre')->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDepartamento,
                'text'   => $item->Nombre,
                'idReniec'   => $item->idReniec,
            ];
        });
    }

}
