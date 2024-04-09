<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\TipoSubsector;


class Establecimiento extends ModelSIGH {

    protected $table = 'Establecimientos';

    protected $primaryKey = 'IdEstablecimiento';

    protected $fillable = [
        'IdEstablecimiento',
        'Codigo',
        'Nombre',
        'IdDistrito',
        'IdTipoSubsector',
        'IdTipo',
        'CodigoInstitucion',
        'CodigoClasificación',
        'codigoTipo',
        'CódigoDISA',
        'Dirección',
        'Cnorte',
        'Ceste',
        'CodigoTipoCat',
        'Estado',
        'CodigoRed',
        'CodigoMicrorred',
        'Telefono',
        'Horario',
        'Tipo'

    ];

    protected $casts = [
        'IdDistrito' => 'integer',
        'IdTipoSubsector' => 'integer',
        
      
     
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstablecimiento,
                'text'  => $item->Nombre,
            ];
        });
    } 

    public function Distrito(){
        return $this->belongsTo(Distrito::class,'IdDistrito');
    }

    public function TipoSubsector(){
        return $this->belongsTo(TipoSubsector::class,'IdTipoSubsector');
    }

 

    public function saveData($request){        
        $this->Codigo=$request->Codigo;
        $this->Nombre=$request->Nombre;
        $this->IdDistrito=$request->IdDistrito;
        $this->IdTipoSubsector=$request->IdTipoSubsector;

        $this->Tipo=$request->Tipo;
                 
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
