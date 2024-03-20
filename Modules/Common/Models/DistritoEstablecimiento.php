<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;


/*El servio es un alias vinculado a la tabla especialidades */
class DistritoEstablecimiento  extends ModelSIGH
{
    protected $table = 'Distritos';

    protected $primaryKey = 'IdDistrito';
    
    protected $fillable = [
        'IdDistrito',
    
    ];
    protected $casts = [
        'IdDistrito' => 'integer',
        'Nombre'=>'string',        
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDistrito,
                'text'  => $item->Nombre,
            
                
            ];
        });
    }

    
    
    public function deleteData(){
        return $this->delete();
    } 

}
