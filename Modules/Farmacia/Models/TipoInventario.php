<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */
class TipoInventario  extends ModelSIGH
{
    protected $table = 'farmTipoInventario';

    protected $primaryKey = 'idTipoInventario';
    
    protected $fillable = [
        'Descripcion',

     
        
    ];
    protected $casts = [
        'idTipoInventario' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoInventario,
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
