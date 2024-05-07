<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */
class Subsector  extends ModelSIGH
{
    protected $table = 'TiposSubsector';

    protected $primaryKey = 'IdTipoSubsector';
    
    protected $fillable = [
        'Descripcion',

     
        
    ];
    protected $casts = [
        'IdTipoSubsector' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSubsector,
                'text'  => $item->Descripcion,
            
                
            ];
        });
    }

    public function saveData($request){                  
             
        $this->Descripcion=$request->Descripcion;                  
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
