<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class Colegio extends ModelBase {

    protected $table = 'RefColegios';

    protected $primaryKey = 'IdColegio';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdColegio',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdColegio,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();

        foreach(Profesion::all() as $profesion)
        {
            $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoColegio', ['idProfesion'=> $profesion->IdProfesion]);
            if($result['success']) {
                $row = $result['data'];
                $profesion->update(['IdColegio' => $row['codigo_colegio']]);
                $model = Colegio::updateOrCreate(
                    ['IdColegio' => $row['codigo_colegio']],
                    ['Descripcion' => $row['descripcion']]
                );
            }
        }
    }
}

