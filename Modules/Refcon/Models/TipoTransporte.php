<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class TipoTransporte extends ModelBase {

    protected $table = 'RefTiposTransporte';

    protected $primaryKey = 'IdTipoTransporte';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdTipoTransporte',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoTransporte,
                'text'  => $item->Descripcion
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoTipoTransporte');

        if($result['success']){
            foreach ($result['data'] as $row) {
                $model = TipoTransporte::updateOrCreate(
                    ['IdTipoTransporte' => $row['codigo_tipo_transporte']],
                    ['Descripcion' => $row['tipo_transporte']]
                );
            }
        }
    }
}

