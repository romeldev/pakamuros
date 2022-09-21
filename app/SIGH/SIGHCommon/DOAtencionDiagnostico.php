<?php

namespace App\SIGH\SIGHCommon;

class DOAtencionDiagnostico extends ModelSIGH {

    protected $table = 'AtencionesDiagnosticos';
    protected $primaryKey = 'IdAtencionDiagnostico';

    protected $fillable = [
        'IdAtencionDiagnostico',
        'IdAtencion',
        'IdClasificacionDx',
        'IdDiagnostico',
        'IdSubclasificacionDx',
        'labConfHIS',
        'GrupoHIS',
        'SubGrupoHIS',
        'IdUsuario',
        'Estado',
    ];
}