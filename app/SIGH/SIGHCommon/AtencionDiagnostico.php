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

    public function insertar()
    {
        $data = [
            'IdSubclasificacionDx' => $this->IdSubclasificacionDx,
            'IdClasificacionDx' => $this->IdClasificacionDx,
            'IdDiagnostico' => $this->IdDiagnostico,
            'IdAtencion' => $this->IdAtencion,
            'labConfHIS' => $this->labConfHIS,
            'GrupoHIS' => $this->GrupoHIS,
            'SubGrupoHIS' => $this->SubGrupoHIS,
        ];
        // dd($data);
        $diagnostico = AtencionDiagnostico::create($data);
        return $diagnostico;
    }
}