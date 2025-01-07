<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class PacienteDatosAdd extends ModelSIGH {

    protected $table = 'PacientesDatosAdicionales';

    protected $primaryKey = 'idPaciente';

    public $incrementing = false;

    protected $fillable = [
        'idPaciente',
        'antecedentes',
        'antecedAlergico',
        'antecedObstetrico',
        'antecedQuirurgico',
        'antecedFamiliar',
        'antecedPatologico',
        'madreDNI',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'NroOrdenHijo',
        'FNacimientoCalculada',
    ];

    protected $casts = [
        'idPaciente' => 'integer',
    ];

    public function getAntecedentesArrayAttribute()
    {
        $data = [];
        if($value = trim($this->antecedentes)) $data['otros'] = $value;
        if($value = trim($this->antecedAlergico)) $data['alergicos'] = $value;
        if($value = trim($this->antecedObstetrico)) $data['obstetricos'] = $value;
        if($value = trim($this->antecedQuirurgico)) $data['quirurgicos'] = $value;
        if($value = trim($this->antecedFamiliar)) $data['familiares'] = $value;
        if($value = trim($this->antecedPatologico)) $data['patologicos'] = $value;
        return $data;
    }

    public function getAntecedentesTextAttribute()
    {
        $lines = [];

        if($quirurgicos = trim($this->antecedQuirurgico)) {
            $lines[] = "Quirúrgicos: $quirurgicos";
        }
        
        if($alergicos = trim($this->antecedAlergico)) {
            $lines[] = "Alérgicos: $alergicos";
        }

        if($patologicos = trim($this->antecedPatologico)) {
            $lines[] = "Patológicos: $patologicos";
        }

        if($familiares = trim($this->antecedFamiliar)) {
            $lines[] = "Familiares: $familiares";
        }

        if($obstetricos = trim($this->antecedObstetrico)) {
            $lines[] = "Obstétricos: $obstetricos";
        }

        if($otros = trim($this->antecedentes)) {
            $lines[] = "Otros: $otros";
        }

        return implode("\n", $lines);
    }
}
