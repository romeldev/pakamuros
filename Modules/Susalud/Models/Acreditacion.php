<?php

namespace Modules\Susalud\Models;

use App\SIGH\Models\Common\Empleado;
use Modules\Reporte\Traits\ReporteAcreditacion;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Models\Catalogo\TipoDocumento;

class Acreditacion extends ModelSusalud {

    use ReporteAcreditacion;

    protected $table = 'SUSALUD_ACREDITACIONES';

    const TYPE_API = 'API';
    const TYPE_MANUAL = 'MANUAL';

    const STATUS_PENDIENTE = 'PENDIENTE';
    const STATUS_AUTORIZADA = 'AUTORIZADA';
    const STATUS_ERROR = 'ERROR';
    const STATUS_CANCELADO = 'CANCELADO';

    protected $fillable = [
        'TYPE',
        'FECHA_AUTORIZACION',
        'NRO_AUTORIZACION',
        'ID_TIPO_DOCUMENTO',
        'NRO_DOCUMENTO',
        'APELLIDO_PATERNO',
        'APELLIDO_MATERNO',
        'NOMBRES',
        'CO_ASEGURADORA',
        'CO_AFILIACION',
        'ID_PACIENTE',
        'ID_TRANSACTION',
        'ID_REGISTRADOR',
        'REQ_SOL',
        'FECHA_ATENCION',
        'STATUS',
        'STATUS_MESSAGE',
        'APELLIDOS_NOMBRES',
    ];

    protected $casts = [
        'FECHA_AUTORIZACION' => 'datetime',
        'ID_PACIENTE' => 'integer',
        'ID_TRANSACTION' => 'integer',
        'ID_REGISTRADOR' => 'integer',
        'REQ_SOL' => 'array',
        'FECHA_ATENCION' => 'date',
    ];


    public function getFeAutorizacionAttribute() {
        if ($this->FECHA_AUTORIZACION) {
            if ($this->HORA_AUTORIZACION) {
                return $this->FECHA_AUTORIZACION->setTimeFromTimeString($this->HORA_AUTORIZACION);
            } else {
                return $this->FECHA_AUTORIZACION;
            }
        }
    }

    public function transaction() {
        return $this->belongsTo(Transaction::class, 'ID_TRANSACTION', 'ID');
    }

    public function registrador() {
        return $this->belongsTo(Empleado::class, 'ID_REGISTRADOR', 'IdEmpleado')->withDefault();
    }

    public function aseguradora() {
        return $this->belongsTo(Iafas::class, 'CO_ASEGURADORA', 'CO_IAFASCODE')->withDefault();
    }

    public function tipoDocumento() {
        return $this->belongsTo(TipoDocumento::class, 'ID_TIPO_DOCUMENTO', 'CO_DNICODE')->withDefault();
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
