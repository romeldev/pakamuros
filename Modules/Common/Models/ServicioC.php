<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\TipoServicio;


/*El servio es un alias vinculado a la tabla especialidades */
class ServicioC  extends ModelSIGH
{
    protected $table = 'Servicios';

    protected $primaryKey = 'IdServicio';
    
    protected $fillable = [
        'Nombre',
        'IdEspecialidad',
        'IdTipoServicio',
        'Codigo',
        'SVG',
        'IdProducto',        
        'soloTipoSexo',
        'maximaEdad',
        'codigoServicioSEM',
        'ubicadoSEM',
        'codigoServicioHIS',
        'CostoCeroCE',
        'MinimaEdad',
        'idEstado',
        'Triaje',
        'Triaje',
        'Triaje',
        
        

        
    ];
    protected $casts = [
        'IdServicio' => 'integer',
        'IdDepartamento'=>'integer',        
        'IdServicioCatalogo' => 'integer',
        'IdUps'=>'integer',   
        'IdTipoServicio' => 'integer',   
        'MedicoNoMedico' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'IdUps'  => $item->IdUps,
                'IdTipoServicio'  => $item->IdTipoServicio,
                'IdDepartamento'=>$item->IdDepartamento,
                
            ];
        });
    }
    public function scopeDisplaySelect2($builder)
    {
        return $builder->with('especialidades', 'TipoServicio')->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => ($item->especialidades->Nombre ?? 'Sin especialidad') . ' - ' . $item->Nombre,
                'IdServicioGeneral' => $item->IdTipoServicio,
            ];
        });
    }
    public function scopeDisplaySelect3($builder)
    {
        return $builder->with('especialidades', 'TipoServicio')->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => ($item->especialidades->Nombre ?? 'Sin especialidad') . ' - ' . $item->Nombre,
                'IdServicioGeneral2' => $item->IdTipoServicio,
            ];
        });
    }
    public function especialidades(){
        return $this->belongsTo(Especialidad::class,'IdEspecialidad')->withDefault();
    }

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio')->withDefault();
    }
  
    public function DepartamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class,'IdDepartamento')->withDefault();
    }

    public function ServicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class,'IdServicioCatalogo')->withDefault();
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps')->withDefault()->withDefault();;
    }
    
    public function camasProp()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario');
    }
    public function camasAct()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario');
    }
    
    public function saveData($request){                  
             
        $this->Nombre=$request->Nombre;
        $this->IdDepartamento=$request->IdDepartamento;                     
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;  
        $this->MedicoNoMedico=$request->MedicoNoMedico;  
        $this->IdServicioCatalogo=$request->IdServicioCatalogo;  
        $this->IdUps=$request->IdUps;                     
        $this->IdTipoServicio=$request->IdTipoServicio;                     
        $this->save();   
        return $this;
    } 
    
    public function deleteData(){
        return $this->delete();
    } 

}
