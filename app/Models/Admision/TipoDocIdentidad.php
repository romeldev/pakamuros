<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoDocIdentidad extends Model
{
    public $timestamps = false;
    protected $table = 'TiposDocIdentidad';
    protected $primaryKey = 'IdDocIdentidad';
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDocIdentidad,
                'text'   => $item->Descripcion
            ];
        });
    }

    public static function DisplayCaja()
    {
        return [
            ['value' => '1', 'text' => 'DNI', 'length' => 8, 'lengExacto' => true, 'type' => 'number'],
            ['value' => '4', 'text' => 'CARNET EXTRANJERIA', 'length' => 12, 'lengExacto' => false, 'type' => 'text'],
            ['value' => '6', 'text' => 'RUC', 'length' => 11, 'lengExacto' => true, 'type' => 'number'],
            ['value' => '7', 'text' => 'PASAPORTE', 'length' => 12, 'lengExacto' => false, 'type' => 'text'],
            ['value' => '0', 'text' => 'PART.NACIMIENTO', 'length' => 15, 'lengExacto' => false, 'type' => 'text'],
        ];
    }
}
