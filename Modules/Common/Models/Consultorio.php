<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\Maestro\Models\TipoServicio;
use Modules\Maestro\Models\UpsRenaes;

class Consultorio  extends ModelSIGH
{
    protected $table = 'VConsultorios';

    protected $primaryKey = 'IdConsultorio';
    
    protected $fillable = [
        'Nombre',
        'IdServicio',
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
        'EsTriaje',
        'EsTopico',
        'TipoEmergencia',
        'TiempoPromedioAtencion',
    ];
    protected $casts = [
        'IdServicio' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdProducto' => 'integer',
        'soloTipoSexo' => 'integer',
        'maximaEdad' => 'integer',

        'MinimaEdad' => 'integer',
        'idEstado' => 'integer',

        'Triaje' => 'boolean',
        'EsObservacionEmergencia' => 'boolean',
        'UsaModuloNinoSano' => 'boolean',
        'UsaModuloMaterno' => 'boolean',
        'UsaGalenHos' => 'boolean',
        'TipoEdad' => 'integer',
        'UsaFUA' => 'boolean',
        'FuaTipoAnexo2015' => 'integer',
        'EsTriaje' => 'boolean',
        'EsTopico' => 'boolean',
        'TipoEmergencia' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdConsultorio,
                'text'  => $item->Nombre,
            ];
        });
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio2::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio')->withDefault();
    }

    public function upsHis()
    {
        return $this->belongsTo(UpsRenaes::class, 'codigoServicioHIS', 'UPS')->withDefault();
    }

    public function upsSem()
    {
        return $this->belongsTo(UpsRenaes::class, 'codigoServicioSEM', 'UPS')->withDefault();
    }

    public function upsFua()
    {
        return $this->belongsTo(UpsRenaes::class, 'codigoServicioFUA', 'UPS')->withDefault();
    }
}
