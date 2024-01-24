<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class Especialidad extends ModelBase {

    protected $table = 'RefEspecialidades';

    protected $primaryKey = 'IdEspecialidad';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdEspecialidad',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoEspecialidades');

        if($result['success']) {
            foreach ($result['data'] as $row) {
                $model = Especialidad::updateOrCreate(
                    ['IdEspecialidad' => $row['codigo_especialidad']],
                    ['Descripcion' => $row['especialidad']]
                );
            }
        }
    }
}

