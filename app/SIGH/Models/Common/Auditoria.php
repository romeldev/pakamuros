<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class Auditoria extends ModelSIGH {

    protected $table = 'Auditoria';

    protected $primaryKey = 'IdAuditoria';

    const CONSULTAR = 'C';
    const AGREGAR = 'A';
    const MODIFICAR = 'M';
    const ELIMINAR = 'E';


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
    ];

    protected $casts = [
        'FechaHora' => 'datetime'
    ];

    public static function Agregar($IdEmpleado, $Accion, $IdRegistro, $Tabla): ?Auditoria
    {
        return Auditoria::create([
            'IdEmpleado' => $IdEmpleado,
            'Accion' => $Accion,
            'IdRegistro' => $IdRegistro,
            'Tabla' => $Tabla,
            'FechaHora' => now()
        ]);
    }

    public static function AgregarV($IdEmpleado, $Accion, $IdRegistro, $Tabla, $idListItem, $nombrePc, $observaciones): Auditoria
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
            'nombrePc' => $NombrePc?? deviceName(),
        ]);
    }
}
