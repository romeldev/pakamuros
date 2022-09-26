<?php

namespace App\SIGH\SIGHCommon;

class PacienteDatosAdd extends ModelSIGH {

    protected $table = 'PacientesDatosAdicionales';
    protected $primaryKey = 'idPaciente';

    protected $fillable = [
        'idPaciente',
        'antecedentes',
        'antecedAlergico',
        'antecedObstetrico',
        'antecedQuirurgico',
        'antecedFamiliar',
        'antecedPatologico',
        'FNacimientoCalculada',
    ];

    
    public static function DatosPersonalesAgregar()
    {
        dd('PacienteDatosAdd.php > DatosPersonalesAgregar()');
    }
}