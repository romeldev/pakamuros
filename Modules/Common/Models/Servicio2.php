<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class Servicio2  extends ModelSIGH
{
    protected $table = 'VServicios';

    protected $primaryKey = 'IdServicio';
    
    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'IdTipoServicio',
        'IdServicioCatalogo',
        'IdUps',        
        'TiempoPromedioAtencion',
        'MedicoNoMedico',
    ];
    protected $casts = [
        'IdDepartamento' => 'integer',
        'IdTipoServicio'=>'integer',        
        'IdServicioCatalogo' => 'integer',
        'IdUps'=>'integer',   
        'IdTipoServicio' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
        'MedicoNoMedico' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
            ];
        });
    }

    public function consultorios()
    {
        return $this->hasMany(Consultorio::class, 'IdServicio', 'IdServicio');
    }
}
