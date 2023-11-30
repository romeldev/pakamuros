<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Ups extends ModelSISRRHH
{
  protected $table = 'Ups'; 
    protected $primaryKey = 'IdUps';
    protected $fillable = [
        'IdUpsPlantilla',
        'IdDepartamento',
        'Estado',
        

    ];

    protected $casts = [
        'IdUps' => 'integer',
        'IdUpsPlantilla' => 'integer',
        'IdDepartamento' => 'integer',   


    ];
    
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUps,
                'text'  => $item->NombreUps,
                'IdDepartamento' => $item->IdDepartamento,
            ];
        });
    }

    public function Departamento(){
        return $this->belongsTo(Departamento::class,'IdDepartamento');
    }

    public function UpsPlantilla(){
        return $this->belongsTo(UpsPlantilla::class,'IdUpsPlantilla');
    }

    public function getNombreUpsAttribute()
    {
        return $this->UpsPlantilla->Denominacion;
    }


}
