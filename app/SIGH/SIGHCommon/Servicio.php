<?php

namespace App\SIGH\SIGHCommon;

class Servicio extends ModelSIGH {

    protected $table = 'Servicios';
    protected $primaryKey = 'IdServicio';

    protected $fillable = [
        'IdServicio',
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
}
