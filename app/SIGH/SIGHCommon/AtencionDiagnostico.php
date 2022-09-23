<?php

namespace App\SIGH\SIGHCommon;

class AtencionDiagnostico extends ModelSIGH {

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
    ];

    public static function ActualizarDiagnosticosAtencion()
    {
        dd('AtencionDiagnostico.php ActualizarDiagnosticosAtencion');
    }
}