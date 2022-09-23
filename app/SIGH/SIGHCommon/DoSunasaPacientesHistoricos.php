<?php

namespace App\SIGH\SIGHCommon;

class DoSunasaPacientesHistoricos extends ModelSIGH {

    protected $table = 'SunasaPacientesHistoricos';
    protected $primaryKey = 'idSunasaPacienteHistorico';

    protected $fillable = [
        'idPaciente',
        'IdUsuarioAuditoria',
        'idSunasaPacienteHistorico',
        'IdPaciente',
        'CodigoIAFA',
        'idPaisTitular',
        'idTipoDocumentoTitular',
        'NroDocumentoTitular',
        'ApellidoCasada',
        'ValidacionRegIdentidad',
        'NroCarnetIdentidad',
        'EstadoDelSeguro',
        'IdAfiliacion',
        'ProductoYplan',
        'FechaInicioAfiliacion',
        'FechaFinalAfiliacion',
        'idRegimen',
        'CodigoEstablecimientoIAFA',
        'CodigoEstablecimientoRENAES',
        'idParentesco',
        'RUCempleador',
        'AnteriorIdTipoDocumentoAsegurado',
        'AnteriorNroDocumentoAsegurado',
        'DNIusarioOperacion',
        'idOperacion',
        'FechaEnvio',
        'SisSepelioParienteEncargado',
        'SisSepelioDni',
        'SisSepelioFnacimiento',
        'SisSepelioSexo',
        'SisNroAfiliacion',
        'YaNoTieneSeguro',
        'NuevoSeguro', //'No se graba en la tabla
    ];
}