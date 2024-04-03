<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\Common\Models\Departamentos;
use App\SIGH\Models\Maestra\TipoServicio;

/*El servio es un alias vinculado a la tabla especialidades */
class Provincias  extends ModelSIGH
{
    protected $table = 'Provincias';

    protected $primaryKey = 'IdProvincia';
    
    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        
    ];
    protected $casts = [
        'IdProvincia' => 'integer',
        'IdDepartamento'=>'integer',        
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProvincia,
                'text'  => $item->Nombre,
                'IdDepartamento'=>$item->IdDepartamento,
                
            ];
        });
    }

    public function departamento()
    {
        return $this->belongsTo(Departamentos::class, 'IdDepartamento', 'IdDepartamento')->withDefault();
    }
    public function saveData($request){                  
             
        $this->Nombre=$request->Nombre;
        $this->IdDepartamento=$request->IdDepartamento;                                        
        $this->save();   
        return $this;
    } 
    
    public function deleteData(){
        return $this->delete();
    } 

}
