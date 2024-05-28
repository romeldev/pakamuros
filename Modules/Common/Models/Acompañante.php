<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;
use App\Models\ModelSIGH;


/*El servio es un alias vinculado a la tabla especialidades */
class Acompañante  extends ModelBase
{
    protected $table = 'sm_TiposAcompanante';

    protected $primaryKey = 'IdTipoAcompanante';
    const PADRE = 1;

    const MADRE = 2;
    
    const TUTOR = 3;
    protected $fillable = [
        'TipoAcompanante'
        
        
    ];
    protected $casts = [
        'TipoAcompanante' => 'string'
          
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
              //  'value' => $item->IdDistrito,
              'value' => $item->IdTipoAcompanante,
                'text'  => $item->TipoAcompanante
               // 'IdProvincia'=>$item->IdProvincia,
                
            ];
        });
    }

    public function provincia()
    {
        return $this->belongsTo(Provincias::class, 'IdProvincia', 'IdProvincia')->withDefault();
    }
    public function saveData($request){                  
             
        $this->TipoAcompanante=$request->TipoAcompanante;
                                      
        $this->save();   
        return $this;
    } 
    
    public function deleteData(){
        return $this->delete();
    } 

}
