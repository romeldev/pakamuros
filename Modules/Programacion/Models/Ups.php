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
        'Estado'
    ];

    protected $casts = [
        'IdUps' => 'integer',
        'IdUpsPlantilla' => 'integer',
        'IdDepartamento' => 'integer',        
    ];
    
    public function Departameto(){
        return $this->belongsTo(Departamento::class,'IdDepartamento');
    }

    public function UpsPlantilla(){
        return $this->belongsTo(UpsPlantilla::class,'IdUpsPlantilla');
    }


}
