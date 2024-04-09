<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
use Modules\Common\Models\Servicio;

class Consultorio extends ModelSIGH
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
        'ubicacionSEM',
        'codigoServicioHIS',
        'CostoCeroCE',
        'MinimaEdad',
        'idEstado',
        'Triaje',
        'EsObservacionEmergencia',
        'UsaModuloNinoSano',
        'UsaModuloMaterno',
        'UsaGalenHos',
        'TipoEdad',
        'UsaFUA',
        'codigoServicioSuSalud',
        'codigoServicioFUA',
        'FuaTipoAnexo2015',
        'codigoServicioRenaes',
        'usaNacimiento',
        'MaxCuposCitasHoySIS',
        'MaxCuposCitasAdelandatasSIS',
        'MaxCuposCitasAdelantadas',
        'MaxCuposAdicionales',
        'emergenciaCorrelativo',
        'NoUsaMensajeTexto',     
        'NoUsaMensajeTexto',
        'TipoEmergencia',
        'TiempoPromedioAtencion',        
        'Color',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdProducto' => 'integer',
        'idEstado' => 'integer',
        'EsObservacionEmergencia' => 'boolean',
        'UsaFUA' => 'boolean',
        'Triaje' => 'boolean',
        'TiempoPromedioAtencion'=>'integer',  
        'EsTriaje' => 'boolean',
        'TipoEmergencia' => 'integer',     
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->where('idEstado',1)
                       ->orderBy('Nombre')
                       ->get()
                       ->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'IdEspecialidad'  => $item->IdEspecialidad,
                'TiempoPromedioAtencion'=>$item->TiempoPromedioAtencion,
                'IdTipoServicio'    => $item->IdTipoServicio
            ];
        });
    } 

    public function scopeDisplaySelectPc($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'IdDepartamentoId'=>$item->Especialidades->IdDepartamento,
                'IdEspecialidad'=>$item->IdEspecialidad,
            ];
        });
    } 

    public function Especialidades(){
        return $this->belongsTo(Servicio::class,'IdEspecialidad')->withDefault();
    }


}
    
    
