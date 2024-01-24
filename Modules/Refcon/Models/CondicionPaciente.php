<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class CondicionPaciente extends ModelBase {

    protected $table = 'RefCondicionesPaciente';

    protected $primaryKey = 'IdCondicionPaciente';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdCondicionPaciente',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionPaciente,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'referencia-interoperabilidad/v1.0/listadoCondicionPaciente');

        if($result['success']) {
            foreach ($result['data'] as $row) {
                $model = CondicionPaciente::updateOrCreate(
                    ['IdCondicionPaciente' => $row['codigo_condicion']],
                    ['Descripcion' => $row['condicion']]
                );
            }
        }
    }
}

