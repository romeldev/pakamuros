<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class AtencionDatoAdicional extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "AtencionesDatosAdicionales";
    public $timestamps = false;
    protected $primaryKey = "IdAtencion";
    public $incrementing = true;
    protected $fillable = [
        "idAtencion",
        "DireccionDomicilio",
        "NombreAcompaniante",
        "Observacion",
        "ProximaCita",
        "NumeroDeHijos",
        "IdSiaSis",
        "FuaCodigoPrestacion",
        "SisCodigo",
        "IdTipoReferenciaOrigen",
        "IdTipoReferenciaDestino",
        "IdEstablecimientoOrigen",
        "IdEstablecimientoDestino",
        "IdEstablecimientoNoMinsaOrigen",
        "IdEstablecimientoNoMinsaDestino",
        "HuboInfeccionIntraHospitalaria",
        "TieneNecropsia",
        "IdMedicoRespNacimiento",
        "RecienNacido",
        "NroReferenciaOrigen",
        "NroReferenciaDestino",
        "SeImprimioFicha",
        "sisAfiliacion",
        "referenciaOservicio",
        "referenciaOidDiagnostico",
        "referenciaDservicio",
        "referenciaDfextension",
        "referenciaDftramite",
        "ReferenciaMedicoOColeg",
        "ReferenciaMedicoOIdcolegio",
        "idServicioDestino",
        "idAtencionEmeg_CE",
        "referenciaOdniMedico",
        "acompanianteDNI",
        "emergenciaCorrelativo",
    ];

    public function atencion()
    {
        return $this->hasMany(Atencion::class, 'IdAtencion', 'IdAtencion');
    }




}
