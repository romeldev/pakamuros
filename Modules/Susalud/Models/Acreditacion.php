<?php

namespace Modules\Susalud\Models;

use App\SIGH\Models\Common\Empleado;
use Modules\Reporte\Traits\ReporteAcreditacion;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Models\Catalogo\TipoDocumento;

class Acreditacion extends ModelSusalud {

    use ReporteAcreditacion;

    protected $table = 'SUSALUD_ACREDITACIONES';

    const TIPO_API = 'API';
    const TIPO_MANUAL = 'MANUAL';

    const ESTADO_PENDIENTE = 'PENDIENTE';
    const ESTADO_AUTORIZADA = 'AUTORIZADA';
    const ESTADO_ERROR = 'ERROR';
    const ESTADO_CANCELADO = 'CANCELADO';

    protected $fillable = [
        'TIPO',
        'PRIORIDAD',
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
        'ID_TRANSACCION',
        'ID_REGISTRADOR',
        'REQ_SOL',
        'FECHA_ATENCION',
        'ESTADO',
        'ESTADO_MENSAJE',
        'APELLIDOS_NOMBRES',
    ];

    protected $casts = [
        'FECHA_AUTORIZACION' => 'datetime',
        'ID_PACIENTE' => 'integer',
        'ID_TRANSACCION' => 'integer',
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

    public function transaccion() {
        return $this->belongsTo(Transaccion::class, 'ID_TRANSACCION', 'ID');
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
