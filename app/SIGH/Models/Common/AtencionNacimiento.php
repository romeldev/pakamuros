<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\Models\TipoCondicionRecienNacido;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Sexo;
use Modules\Enfermeria\Models\DiagnosticoMuerteFetal;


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
        'Talla' => 'decimal:2',
        'Peso' => 'decimal:2',
        'IdCondicionRN' => 'integer',
        'IdPacienteNacido' => 'integer',
        'IdDocIdentidad' => 'integer',
        'FechaNacimiento' => 'datetime',
        'ClamplajeFecha' => 'datetime',
        'EdadSemanas' => 'integer'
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

    public function diagnosticosMuerteFetal(){
        return $this->hasMany(DiagnosticoMuerteFetal::class, 'IdNacimiento');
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
        $this->saveDiagnosticos($request);
        

        
        return $this;
    }

    public function saveDiagnosticos($request){

        $this->diagnosticosMuerteFetal()->delete();

        if($this->IdCondicionRN == 2){
            $diagnosticos = collect($request->Diagnosticos);
            $dx = $diagnosticos->map(function($dx){
                return [
                    'IdNacimiento' => $this->IdNacimiento,
                    'IdDiagnostico' => $dx['IdDiagnostico'],
                    'IdSubclasificacionDx' => $dx['IdSubclasificacionDx'],
                    'IdOrdenDx' => $dx['IdOrdenDx']
                ];
            });
    
            DiagnosticoMuerteFetal::insert($dx->toArray());
        }
        
    }

    public function deleteData(){
        //dd($this->IdCondicionRN);
        $this->delete();
        if($this->IdCondicionRN == 2) $this->diagnosticosMuerteFetal()->delete();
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
