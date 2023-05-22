<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class AtencionEstanciaHospitalaria extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "AtencionesEstanciaHospitalaria";
    public $timestamps = false;
    protected $primaryKey = "IdEstanciaHospitalaria";
    public $incrementing = true;
    protected $fillable = [
        "IdEstanciaHospitalaria",
        "Secuencia",
        "FechaOcupacion",
        "HoraOcupacion",
        "FechaDesocupacion",
        "HoraDesocupacion",
        "IdServicio",
        "IdCama",
        "DiasEstancia",
        "IdMedicoOrdena",
        "IdFacturacionServicio",
        "IdAtencion",
        "LlegoAlServicio",
        "idProducto",
        "IdMedicoOrdenaOrigen",
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function servicio()
    {
        return $this->hasOne(Servicio::class,'IdServicio','IdServicio');
    }




}
