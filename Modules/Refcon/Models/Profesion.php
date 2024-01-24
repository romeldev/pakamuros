<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefon;

class Profesion extends ModelBase {

    protected $table = 'RefProfesiones';

    protected $primaryKey = 'IdProfesion';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdProfesion',
        'Descripcion',
        'IdColegio',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProfesion,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public static function sync()
    {
        $servicioRefcon = new ServicioRefon();
        $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoProfesiones');

        if($result['success']){
            foreach ($result['data'] as $row) {
                $model = Profesion::updateOrCreate(
                    ['IdProfesion' => $row['codigo_profesion']],
                    ['Descripcion' => $row['profesion']]
                );
            }
        }
    }

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'IdColegio', 'IdColegio')->withDefault();
    }
}

