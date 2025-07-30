<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Model;
use Modules\His\Models\HisDiagnostico;

class TiposDocHIS extends Model
{
    // Especificamos el nombre de la tabla
    protected $table = 'TiposDocHIS';

    // Especificamos la clave primaria (si no es 'id')
    protected $primaryKey = 'IdDocHis';

    // Si la tabla no usa timestamps, desactivamos los timestamps automáticos
    public $timestamps = false;

    // Definir los campos que se pueden asignar masivamente
    protected $fillable = [
        'Codigo', 'Descripcion', 'fg_estado', 'longitud',
        'TipoCaracter', 'TipoLongitud', 'IdFuncion'
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDocHis,
                'text'  => $item->Descripcion
            ];
        });
    }
}
