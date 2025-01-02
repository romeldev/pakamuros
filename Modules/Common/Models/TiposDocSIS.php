<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Model;
use Modules\His\Models\HisDiagnostico;

class TiposDocSIS extends Model
{
    // Especificamos el nombre de la tabla para conectar con TIPODOCSIS
    protected $table = 'SIGH_SIS.dbo.a_tipodocumento';

    // Especificamos la clave primaria (si no es 'id')
    protected $primaryKey = 'ide_IdTipoDocumento';

    // Si la tabla no usa timestamps, desactivamos los timestamps automáticos
    public $timestamps = false;

    // Definir los campos que se pueden asignar masivamente
    protected $fillable = [
        'ide_Descripcion'
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->ide_IdTipoDocumento,
                'text'  => $item->ide_Descripcion
            ];
        });
    }
}
