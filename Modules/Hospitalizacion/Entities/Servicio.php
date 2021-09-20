<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Servicio extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Servicios";
    protected $primaryKey = "IdServicio";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Nombre",
        "IdEspecialidad",
        "IdTipoServicio",
        "Codigo",
        "SVG",
        "IdProducto",
        "soloTipoSexo",
        "maximaEdad",
        "codigoServicioSEM",
        "ubicacionSEM",
        "codigoServicioHIS",
        "CostoCeroCE",
        "MinimaEdad",
        "idEstado",
        "Triaje",
        "EsObservacionEmergencia",
        "UsaModuloNinoSano",
        "UsaModuloMaterno",
        "UsaGalenhos",
        "TipoEdad",
        "UsaFUA",
        "codigoServicioSuSalud",
        "codigoServicioFUA",
        "FuaTipoAnexo2015",
        "codigoServicioRenaes",
        "usaNacimiento",
        "MaxCuposCitasHoySIS",
        "MaxCuposCitasAdelantadasSIS",
        "MaxCuposAdicionales",
        "emergenciaCorrelativo",
        "NoUsaMensajeTexto",
    ];



    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function tipo_servicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio');
    }

    public function camas()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario', 'IdServicio');
    }
}
