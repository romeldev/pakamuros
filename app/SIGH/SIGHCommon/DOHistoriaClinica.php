<?php

namespace App\SIGH\SIGHCommon;

class DOHistoriaClinica extends ModelSIGH {

    protected $table = 'HistoriasClinicas';
    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'IdTipoNumeracionAnterior',
        'NroHistoriaClinicaAnterior',
        'IdTipoNumeracion',
        'NroHistoriaClinica',
        'FechaCreacion',
        'FechaPasoAPasivo',
        'IdTipoHistoria',
        'IdEstadoHistoria',
        'IdPaciente',
    ];

    public function insertar()
    {
        
    }

    public function actualizar()
    {

    }

    public function eliminar()
    {

    }

    public function generarHistoria()
    {

    }
}