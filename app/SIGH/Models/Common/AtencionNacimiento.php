<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\Models\TipoCondicionRecienNacido;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Sexo;

use function App\SIGH\SIGHCommon\dd;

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

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdCondicionRN' => 'integer',
        'IdPacienteNacido' => 'integer',
        'IdDocIdentidad' => 'integer',
        'FechaNacimiento' => 'datetime',
        'ClamplajeFecha' => 'datetime',
    ];

    public function sexo(){
        return $this->belongsTo(Sexo::class, 'IdTipoSexo');
    }

    public function condicion(){
        return $this->belongsTo(TipoCondicionRecienNacido::class, 'IdCondicionRN');
    }

    public function tipoDocumento(){
        return $this->belongsTo(DocIdentidad::class, 'IdDocIdentidad');
    }


    public function saveData($request){

        $this->FechaNacimiento  = $request->FechaNacimiento;
        $this->EdadSemanas  = $request->EdadSemanas;
        $this->Talla  = $request->Talla;
        $this->Peso  = $request->Peso;
        $this->IdTipoSexo  = $request->IdTipoSexo;
        $this->IdCondicionRN  = $request->IdCondicionRN;
        $this->IdAtencion  = $request->IdAtencion;
        $this->IdPacienteNacido  = $request->IdPacienteNacido;
        $this->apgar_1  = $request->apgar_1;
        $this->apgar_5  = $request->apgar_5;
        $this->Clamplaje  = $request->Clamplaje;
        $this->ClamplajeFecha  = $request->ClamplajeFecha;
        $this->NroOrdenHijoEnParto  = $request->NroOrdenHijoEnParto;
        $this->NroOrdenHijo  = $request->NroOrdenHijo;
        $this->docIdentidad  = $request->docIdentidad;
        $this->IdDocIdentidad  = $request->IdDocIdentidad ?? 0;
        $this->save();
        return $this;
    }

    public function deleteData(){
        $this->delete();
    }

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
