<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\Common\Models\Provincias;
use App\SIGH\Models\Maestra\TipoServicio;

/*El servio es un alias vinculado a la tabla especialidades */
class Distritos  extends ModelSIGH
{
    protected $table = 'Distritos';

    protected $primaryKey = 'IdDistrito';
    
    protected $fillable = [
        'Nombre',
        'IdProvincia',
        
    ];
    protected $casts = [
        'IdDistrito' => 'integer',
        'IdProvincia'=>'integer',        
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDistrito,
                'text'  => $item->Nombre,
                'IdProvincia'=>$item->IdProvincia,
                
            ];
        });
    }

    public function provincia()
    {
        return $this->belongsTo(Provincias::class, 'IdProvincia', 'IdProvincia')->withDefault();
    }
    public function saveData($request){                  
             
        $this->Nombre=$request->Nombre;
        $this->IdProvincia=$request->IdProvincia;                                        
        $this->save();   
        return $this;
    } 
    
    public function deleteData(){
        return $this->delete();
    } 

}
