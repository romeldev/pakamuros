<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;


/*El servio es un alias vinculado a la tabla especialidades */
class FarmEstadoInventario  extends ModelSIGH
{
    protected $table = 'farmEstadosInventario';

    protected $primaryKey = 'idEstadoInventario';
    
    protected $fillable = [
        'Estado',

     
        
    ];
    protected $casts = [
        'idEstadoInventario' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idEstadoInventario,
                'text'  => $item->Estado,
            
                
            ];
        });
    }

    public function saveData($request){                  
             
        $this->Estado=$request->Estado;                  
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
