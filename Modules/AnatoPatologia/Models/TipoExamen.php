<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;

//PARA EXAMENES A ELEGIR EN LA SOLICITUD
class TipoExamen extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoTipoExamen';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdTipoExamen';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdTipoExamen',
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoExamen' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoExamen,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdTipoExamen = $request->IdTipoExamen;

        $this->Descripcion = $request->Descripcion;

        $this->save();

        return $this;
    }

}
