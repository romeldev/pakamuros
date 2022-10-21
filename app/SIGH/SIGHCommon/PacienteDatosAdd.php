<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class PacienteDatosAdd extends ModelSIGH {

    protected $table = 'PacientesDatosAdicionales';

    protected $primaryKey = 'idPaciente';

    public $incrementing = false;

    protected $fillable = [
        // 'idPaciente',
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
