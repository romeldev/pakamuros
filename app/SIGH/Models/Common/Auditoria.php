<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Modules\Common\Models\Empleado;

class Auditoria extends ModelSIGH {

    protected $table = 'Auditoria';

    protected $primaryKey = 'IdAuditoria';

    const CONSULTAR = 'C';
    const AGREGAR = 'A';
    const MODIFICAR = 'M';
    const ELIMINAR = 'E';
    const TRANSFERENCIA = 'T';

    protected $fillable = [
        'IdAuditoria',
        'FechaHora',
        'Tabla',
        'IdRegistro',
        'Accion',
        'IdEmpleado',
        'idListItem',
        'nombrePc',
        'observaciones',
        'Payload',
    ];

    protected $casts = [
        'FechaHora' => 'datetime',
        'Payload' => 'array',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function getAccionTextAttribute()
    {
        switch ($this->Accion) {
            case self::CONSULTAR:
                return 'CONSULTAR';
            case self::AGREGAR:
                return 'AGREGAR';
            case self::MODIFICAR:
                return 'MODIFICAR';
            case self::ELIMINAR:
                return 'ELIMINAR';
            case self::TRANSFERENCIA:
                return 'TRANSFERENCIA';
            default:
                return 'DESCONOCIDO';
        }
    }

    public static function Agregar($IdEmpleado, $Accion, $IdRegistro, $Tabla, $NamePc=null, $Payload=null): ?Auditoria
    {
        return Auditoria::create([
            'IdEmpleado' => $IdEmpleado,
            'Accion' => $Accion,
            'IdRegistro' => $IdRegistro,
            'Tabla' => $Tabla,
            'nombrePc' => $NamePc,
            'Payload' => $Payload,
            'FechaHora' => now()
        ]);
    }

    public static function AgregarV($IdEmpleado, $Accion, $IdRegistro, $Tabla, $idListItem=null, $nombrePc=null, $observaciones=null): Auditoria
    {
        return Auditoria::create([
            'IdEmpleado' => $IdEmpleado,
            'Accion' => $Accion,
            'IdRegistro' => $IdRegistro,
            'Tabla' => $Tabla,
            'FechaHora' => now(),
            'idListItem' => $idListItem,
            'nombrePc' => $nombrePc,
            'observaciones' => $observaciones,
        ]);
    }

    public static function registrar($Tabla, $IdRegistro, $Accion, $Observaciones=null, $IdListItem=null, $IdEmpleado=null, $NombrePc=null): Auditoria
    {
        return Auditoria::create([
            'FechaHora' => now(),
            'Tabla' => $Tabla,
            'IdRegistro' => $IdRegistro,
            'Accion' => $Accion,
            'observaciones' => $Observaciones,
            'idListItem' => $IdListItem,
            'IdEmpleado' => $IdEmpleado?? auth()->id(),
            'nombrePc' => $NombrePc?? 'WEB' ?? deviceName(),
        ]);
    }
}
