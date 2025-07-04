<?php

namespace Modules\Susalud\Models;

use Modules\Reporte\Traits\ReporteAcreditacion;

class Acreditacion extends ModelSusalud {

    use ReporteAcreditacion;

    protected $table = 'SUSALUD_ACREDITACIONES';

    protected $fillable = [
        'NRO_AUTORIZACION',
        'ID_TIPO_DOCUMENTO',
        'NUMERO_DOCUMENTO',
        'APELLIDO_PATERNO',
        'APELLIDO_MATERNO',
        'NOMBRES',
        'CO_IAFAS',
        'CO_AFILIACION',
        'ID_PACIENTE',
        'ID_TRANSACTION',
    ];

    protected $casts = [
        'ID_PACIENTE' => 'integer',
        'ID_TRANSACTION' => 'integer',
    ];

    public function transaction() {
        return $this->belongsTo(Transaction::class, 'ID_TRANSACTION', 'ID');
    }


    public function getFullname()
    {
        $aPaterno = trim($this->APELLIDO_PATERNO);
        $aMaterno = trim($this->APELLIDO_MATERNO);
        $nombres = trim($this->NOMBRES);

        $value = "";
        if (!empty($aPaterno)) $value .= $aPaterno;
        if (!empty($aMaterno)) $value .= " " . $aMaterno;
        if (!empty($nombres)) $value .= " " . $nombres;
        return trim($value);
    }
}
