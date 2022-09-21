<?php

namespace App\SIGH\SIGHCommon;

class DOPaciente extends ModelSIGH {

    protected $table = 'Pacientes';
    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'IdPaisNacimiento',
        'ApellidoMaterno',
        'DireccionDomicilio',
        'Observacion',
        'IdTipoNumeracion',
        'IdPaisProcedencia',
        'IdPaciente',
        'ApellidoPaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'NroDocumento',
        'Telefono',
        'Autogenerado',
        'idTipoSexo',
        'IdProcedencia',
        'IdGradoInstruccion',
        'IdEstadoCivil',
        'IdDocIdentidad',
        'IdTipoOcupacion',
        'IdCentroPobladoDomicilio',
        'NombrePadre',
        'NombreMadre',
        'IdPaisDomicilio',
        'NroHistoriaClinica',
        'IdCentroPobladoNacimiento',
        'IdCentroPobladoProcedencia',
        'IdDistritoProcedencia',
        'IdDistritoDomicilio',
        'IdDistritoNacimiento',
        'FichaFamiliar',
        'IdEtnia',
        'GrupoSanguineo',
        'FactorRh',
        'UsoWebReniec',
        'IdIdioma',
        'Email',
        'madreDocumento',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'NroOrdenHijo',
        'madreTipoDocumento',
        'Sector',
        'Sectorista',
    ];
}