<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */
class Departamentos  extends ModelSIGH
{
    protected $table = 'Departamentos';

    protected $primaryKey = 'IdDepartamento';
    
    protected $fillable = [
        'Nombre',

     
        
    ];
    protected $casts = [
        'IdDepartamento' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDepartamento,
                'text'  => $item->Nombre,
            
                
            ];
        });
    }

    public function saveData($request){                  
             
        $this->Nombre=$request->Nombre;                  
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
