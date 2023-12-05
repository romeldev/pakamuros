<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

/*El servio es un alias vinculado a la tabla especialidades */
class Servicio  extends ModelSIGH
{
    protected $table = 'Especialidades'; 
    protected $primaryKey = 'IdEspecialidad';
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
        'IdEspecialidad' => 'integer',
        'IdDepartamento'=>'integer',        
        'IdServicioCatalogo' => 'integer',
        'IdUps'=>'integer',   
        'IdTipoServicio' => 'integer',   
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Nombre,
                'IdUps'  => $item->IdUps,
                'IdTipoServicio'  => $item->IdTipoServicio
                
            ];
        });
    }

    public function TiposServicio(){
        return $this->belongsTo(TiposServicio::class,'IdTipoServicio');
    }
  
  public function DepartamentosHospital(){
        return $this->belongsTo(DepartamentosHospital::class,'IdDepartamento');
    }

    public function ServicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class,'IdServicioCatalogo');
    }

    public function UpsDepartamentoHospital(){
        return $this->belongsTo(UpsD::class,'IdUps');
    }

}
