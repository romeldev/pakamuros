<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Diagnostico extends ModelSIGH {

    protected $table = 'Diagnosticos';

    protected $primaryKey = 'IdDiagnostico';

    protected $fillable = [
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

    protected $casts = [
        'IdCapitulo' => 'integer',
        'IdGrupo' => 'integer',
        'IdCategoria' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaInicioVigencia' => 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdDiagnostico,
                'text' => $item->Descripcion,
                'CodigoCIE10'  => $item->CodigoCIE10,
                'text2'  => $item->CodigoCIE10.' - '.$item->Descripcion,
            ];
        });
    }
}
