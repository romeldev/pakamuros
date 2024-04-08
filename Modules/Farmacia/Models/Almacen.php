<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */
class Almacen  extends ModelSIGH
{
    protected $table = 'farmAlmacen';

    protected $primaryKey = 'idAlmacen';
    
    protected $fillable = [
        'descripcion',

     
        
    ];
    protected $casts = [
        'idAlmacen' => 'integer',
       // 'Descripcion'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion,
            ];
        });
    }

    public function saveData($request){                  
             
        $this->descripcion=$request->descripcion;                  
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
