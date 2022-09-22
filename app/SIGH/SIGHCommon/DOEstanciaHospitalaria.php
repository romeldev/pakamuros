<?php

namespace App\SIGH\SIGHCommon;

class DOEstanciaHospitalaria extends ModelSIGH {

    protected $table = 'AtencionesEstanciaHospitalaria';
    protected $primaryKey = 'IdEstanciaHospitalaria';

    protected $fillable = [
        'DiasEstancia',
        'IdAtencion',
        'IdFacturacionServicio',
        'IdMedicoOrdena',
        'IdCama',
        'IdServicio',
        'HoraDesocupacion',
        'FechaDesocupacion',
        'HoraOcupacion',
        'FechaOcupacion',
        'Secuencia',
        'IdEstanciaHospitalaria',
        'LlegoAlServicio',
        'IdProducto',
        'IdMedicoOrdenaOrigen',
        'IdDiagnosticoTrasferencia',
    ];
}