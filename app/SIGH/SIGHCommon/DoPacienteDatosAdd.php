<?php

namespace App\SIGH\SIGHCommon;

class DoPacienteDatosAdd extends ModelSIGH {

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
        dd('DoPacienteDatosAdd.php > DatosPersonalesAgregar()');
    }
}