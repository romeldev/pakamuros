<?php

namespace Modules\Topico\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;

class MotivoTopico extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.TopicoMotivoAtencion';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdMotivo';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAtencion',
        'Motivo',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivo,
                'text'  => $item->Motivo
            ];
        });
    }

    public function saveData($request)
    {   
        // $this->IdMotivo = $request->IdMotivo;
        $this->IdAtencion = $request->IdAtencion;
        $this->Motivo = $request->Motivo;

        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }

    public function atencionTopico()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
}