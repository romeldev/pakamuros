<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Diagnostico extends ModelSIGH {

    protected $table = 'Diagnosticos';
    protected $primaryKey = 'IdDiagnostico';

    protected $fillable = [
        'IdDiagnostico',
        'CodigoCIE2004',
        'Descripcion',
        'IdCapitulo',
        'IdGrupo',
        'IdCategoria',
        'CodigoExportacion',
        'CodigoCIE9',
        'CodigoCIE10',
        'Gestacion',
        'Morbilidad',
        'Intrahospitalario',
        'Restriccion',
        'EdadMaxDias',
        'EdadMinDias',
        'IdTipoSexo',
        'ClaseDxHIS',
        'DescripcionMINSA',
        'codigoCIEsinPto',
        'FechaInicioVigencia',
        'EsActivo',
    ];
}