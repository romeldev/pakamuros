<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class MotivoReferencia extends ModelBase {

    protected $table = 'RefMotivosReferencia';

    protected $primaryKey = 'IdMotivoReferencia';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdMotivoReferencia',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivoReferencia,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'referencia-interoperabilidad/v1.0/listadoMotivoReferencia');

        if($result['success']){
            foreach ($result['data'] as $row) {
                $model = MotivoReferencia::updateOrCreate(
                    ['IdMotivoReferencia' => $row['codigo_motivo']],
                    ['Descripcion' => $row['motivo']]
                );
            }
        }

    }
}

