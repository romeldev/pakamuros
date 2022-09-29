<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class AtencionNacimiento extends ModelSIGH {

    protected $table = 'AtencionesNacimientos';
    protected $primaryKey = 'IdNacimiento';

    protected $fillable = [
        'IdNacimiento',
        'FechaNacimiento',
        'EdadSemanas',
        'Talla',
        'Peso',
        'IdTipoSexo',
        'IdCondicionRN',
        'IdAtencion',
        'IdPacienteNacido',
        'apgar_1',
        'apgar_5',
        'Clamplaje',
        'ClamplajeFecha',
        'NroOrdenHijoEnParto',
        'NroOrdenHijo',
        'docIdentidad',
        'IdDocIdentidad',
    ];

    public static function ActualizarNacimientosAtencion()
    {
        dd('AtencionNacimiento.php ActualizarNacimientosAtencion');
    }
    public static function AsignaNULLidPacienteNacido()
    {
        dd('AtencionNacimiento.php AsignaNULLidPacienteNacido');
    }
    public static function SeleccionarPorId()
    {
        dd('AtencionNacimiento.php SeleccionarPorId');
    }
    public static function Modificar()
    {
        dd('AtencionNacimiento.php Modificar');
    }
}