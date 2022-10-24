<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\Establecimiento;

class AtencionDatosAdicionales extends ModelSIGH {

    protected $table = 'AtencionesDatosAdicionales';

    protected $primaryKey = 'idAtencion';

    public $incrementing = false;

    protected $fillable = [
        'DireccionDomicilio',
        'NombreAcompaniante',
        'Observacion',
        'ProximaCita',
        'NumeroDeHijos',
        'IdSiaSis',
        'FuaCodigoPrestacion',
        'SisCodigo',
        'IdTipoReferenciaOrigen',
        'IdTipoReferenciaDestino',
        'IdEstablecimientoOrigen',
        'IdEstablecimientoDestino',
        'IdEstablecimientoNoMinsaOrigen',
        'IdEstablecimientoNoMinsaDestino',
        'HuboInfeccionIntraHospitalaria',
        'TieneNecropsia',
        'IdMedicoRespNacimiento',
        'RecienNacido',
        'NroReferenciaOrigen',
        'NroReferenciaDestino',
        'SeImprimioFicha',
        'sisAfiliacion',
        'referenciaOservicio',
        'referenciaOidDiagnostico',
        'referenciaDservicio',
        'referenciaDfextension',
        'referenciaDftramite',
        'ReferenciaMedicoOColeg',
        'ReferenciaMedicoOIdcolegio',
        'idServicioDestino',
        'idAtencionEmeg_CE',
        'referenciaOdniMedico',
        'acompanianteDNI',
        'emergenciaCorrelativo',

        // 'idAtencion',
        // 'DireccionDomicilio',
        // 'NombreAcompaniante',
        // 'Observacion',
        // 'ProximaCita',
        // 'NumeroDeHijos',
        // 'IdSiaSis',
        // 'FuaCodigoPrestacion',
        // 'SisCodigo',
        // 'IdTipoReferenciaDestino',
        // 'IdTipoReferenciaOrigen',
        // 'IdEstablecimientoDestino',
        // 'IdEstablecimientoOrigen',
        // 'IdEstablecimientoNoMinsaDestino',
        // 'IdEstablecimientoNoMinsaOrigen',
        // 'HuboInfeccionIntraHospitalaria',
        // 'TieneNecropsia',
        // 'IdMedicoRespNacimiento',
        // 'RecienNacido',
        // 'NroReferenciaOrigen',
        // 'NroReferenciaDestino',
        // 'SeImprimioFicha',
        // 'NroExpediente', // GR 0402018
    ];

    protected $casts = [
        'IdSiaSis' => 'integer',
        'IdTipoReferenciaOrigen' => 'integer',
        'IdTipoReferenciaDestino' => 'integer',
        'IdEstablecimientoOrigen' => 'integer',
        'IdEstablecimientoDestino' => 'integer',
        'IdEstablecimientoNoMinsaOrigen' => 'integer',
        'IdEstablecimientoNoMinsaDestino' => 'integer',
        'IdMedicoRespNacimiento' => 'integer',
    ];

    public function establecimientoOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstablecimientoOrigen', 'IdEstablecimiento');
    }
}