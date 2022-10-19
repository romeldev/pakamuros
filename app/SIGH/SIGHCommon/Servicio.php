<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\Especialidad;
use App\SIGH\SIGHMaster\TipoServicio;

class Servicio extends ModelSIGH {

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
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdProducto' => 'integer',
        'idEstado' => 'integer',
        'EsObservacionEmergencia' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre
            ];
        });
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad');
    }
}
