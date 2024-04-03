<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoEstablecimient;

/*El servio es un alias vinculado a la tabla especialidades */
class TipoEstablecimiento  extends ModelSIGH
{
    protected $table = 'TipoEstablecimiento';

    protected $primaryKey = 'idtipo';
    
    protected $fillable = [
        'Nombre',

     
        
    ];
    protected $casts = [
        'idtipo' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idtipo,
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
