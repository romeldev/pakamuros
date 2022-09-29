<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class EstanciaHospitalaria extends ModelSIGH {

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

    public static function ActualizarEstanciaHospitalaria()
    {
        dd('EstanciaHospitalaria.php ActualizarEstanciaHospitalaria');
    }
}