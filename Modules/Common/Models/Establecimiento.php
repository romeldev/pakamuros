<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;


use Modules\Common\Models\Distritos;
use Modules\Common\Models\Subsector;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Common\Models\TipoEstablecimiento;
use Modules\Common\Models\DistritoEstablecimiento;


/*El Consultorio es un alias vinculado a la tabla servicios */
class Establecimiento  extends ModelSIGH
{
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
        
        'CodigoTipo',
        'CódigoDISA',
        'Dirección',
        'Cnorte',
        
        'Ceste',
        'Cota',
        'CodigoTipoCat',
        
        'Estado',
        'CodigoRed',
        
        'CodigoMicrorred',
        'Telefono',
        'Horario',
        
        'Tipo',


        'DeletedAt',
        'UpdatedAt',
        'CreatedAt',
    ];

    protected $casts = [

        'IdTipo' => 'integer',
        'IdTipoSubsector' => 'integer',
        'IdDistrito' => 'integer',
        'Estado' => 'integer',
        
        'DeletedAt' => 'datetime',
        'UpdatedAt' => 'datetime',
        'CreatedAt' => 'datetime',
    ];

    public function servicio()
    {
        return $this->belongsTo(Subsector::class, 'IdTipoSubsector', 'IdTipoSubsector')->withDefault();
    }
    public function tipoEst()
    {
        return $this->belongsTo(TipoEstablecimiento::class, 'IdTipo', 'idtipo')->withDefault();
    }
    public function distrito()
    {
        return $this->belongsTo(Distritos::class, 'IdDistrito', 'IdDistrito')->withDefault();
    }
   
    
    
    public function puntoCarga()
    {
        return $this->hasOne(PuntoCarga::class, 'IdEstablecimiento', 'IdConsultorio')->withDefault();
    }

  
    
    public function saveData($request)
    {
       // $this->IdServicio = $request->IdServicio;
        // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;
        $this->Codigo = $request->Codigo;
        $this->Nombre = $request->Nombre;
        $this->IdDistrito = $request->IdDistrito?? null;
        $this->IdTipoSubsector = $request->IdTipoSubsector?? null;
        $this->IdTipo = $request->IdTipo?? null;
        $this->CodigoInstitucion = $request->CodigoInstitucion?? null;
     
        $this->CodigoClasificación = $request->CodigoClasificación?? null;
        $this->CodigoTipo = $request->CodigoTipo?? null;
        $this->CódigoDISA = $request->CódigoDISA?? null;
        $this->Dirección = $request->Dirección?? null;
        
        $this->Cnorte = $request->Cnorte?? null;
        $this->Ceste = $request->Ceste?? null;
        $this->Cota = $request->Cota?? null;
        $this->CodigoTipoCat = $request->CodigoTipoCat?? null;
        $this->Estado = $request->Estado?? null;
        
        $this->CodigoRed = $request->CodigoRed?? null;
        $this->CodigoMicrorred = $request->CodigoMicrorred?? null;
        $this->Telefono = $request->Telefono?? null;
        
        $this->Horario = $request->Horario?? null;
        $this->Tipo = $request->Tipo?? null;

        $this->save();

      //  $this->savePuntoCarga($request);
        // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
        return $this;
    }

   

 

    public function deleteData()
    {
        $this->servicio()->delete();
        $this->tipoEst()->delete();
        $this->distrito()->delete();
       // $this->departamento()->delete();
      //  $this->distrito()->detach();
        return $this->delete();

    }
   
}
