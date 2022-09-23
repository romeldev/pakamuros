<?php

namespace App\SIGH\SIGHCommon;

class DoAtencionDatosAdicionales extends ModelSIGH {

    protected $table = 'AtencionesDatosAdicionales';
    protected $primaryKey = 'idAtencion';

    protected $fillable = [
        'idAtencion',
        'DireccionDomicilio',
        'NombreAcompaniante',
        'Observacion',
        'ProximaCita',
        'NumeroDeHijos',
        'IdSiaSis',
        'FuaCodigoPrestacion',
        'SisCodigo',
        'IdTipoReferenciaDestino',
        'IdTipoReferenciaOrigen',
        'IdEstablecimientoDestino',
        'IdEstablecimientoOrigen',
        'IdEstablecimientoNoMinsaDestino',
        'IdEstablecimientoNoMinsaOrigen',
        'HuboInfeccionIntraHospitalaria',
        'TieneNecropsia',
        'IdMedicoRespNacimiento',
        'RecienNacido',
        'NroReferenciaOrigen',
        'NroReferenciaDestino',
        'SeImprimioFicha',
        'NroExpediente', // GR 0402018
    ];

    public static function AgregarDatosAdicionalesNroexp()
    {
        dd('DoAtencionDatosAdicionales.php AgregarDatosAdicionalesNroexp');
    }
}