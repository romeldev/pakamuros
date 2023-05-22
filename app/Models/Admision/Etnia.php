<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class Etnia extends Model
{
    public $timestamps = false;
    protected $table = 'HIS_tabEtnia';
    protected $primaryKey = 'codetni';
    protected $connection = 'sqlsrv_sigh';



    public static function findByIdReniec(string $idReniec)
    {
        return self::where('idReniec', $idReniec)->first();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('desetni')->get()->transform(function ($item) {
            return [
                'value'  => $item->codetni,
                'text'   => $item->desetni,
            ];
        });
    }
}
