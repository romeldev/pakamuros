<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class TipoDocumento extends ModelBase {

    protected $table = 'RefTiposDocumento';

    protected $primaryKey = 'IdTipoDocumento';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdTipoDocumento',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoDocumento,
                'text'  => $item->Descripcion
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoTipoDocumento');

        if($result['success']){
            foreach ($result['data'] as $row) {
                $model = TipoDocumento::updateOrCreate(
                    ['IdTipoDocumento' => $row['codigo_documento']],
                    ['Descripcion' => $row['descripcion']]
                );
            }
        }
    }
}

