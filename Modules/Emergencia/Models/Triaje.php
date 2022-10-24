<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\Empleado;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHMaster\SubClasificacionDx;

class Triaje extends ModelBase {

    protected $table = "em_triajes";

    // public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    const TIPO_PREADMIN = 1;
    const TIPO_CONSULTA = 2;
    const TIPO_VISITA = 3;

    protected $fillable = [
        // SIGNOS VITALES
        'Tipo',
        'Presion',
        'Temp',
        'Peso',
        'Talla',
        'Pulso',
        'Sato2',
        'Fc',
        'Fr',

        // DATOS ATENCION
        'IdTipoServicio',
        'IdServicio',
        'IdServicioEnvio',
        'IdOrigenAtencion',
        'IdTipoGravedad',
        'IdEmpleado',
        'IdMotivoAtencion',
        'IdDiagnosticoIngreso',
        'IdSubClasificacionDx',

        // PACIENTE
        'SinHistoria',
        'IdPaciente',
        'IdDocIdentidad',
        'NroDocumento',
        'ApellidosNombres',
        'IdTipoEdad',
        'IdTipoSexo',
        'Edad',

        'IdAnamnesis',
        'IdAtencion',
        'IdVisita',

        // ANAMNESIS
        'MotivoConsulta',
        'TiempoEnfermedad',
        'Relato',
        'Antecedentes',
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGenitorurinario',
        'EFLocomotor',
        'EFOtros',
        'Evolucion',
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdServicio' => 'integer',
        'IdServicioEnvio' => 'integer',
        'IdOrigenAtencion' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdEmpleado' => 'integer',
        'IdDiagnosticoIngreso' => 'integer',
        'IdSubClasificacionDx' => 'integer',
        'IdMotivoAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdAnamnesis' => 'integer',
        'IdAtencion' => 'integer',
        'IdVisita' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function servicioEnvio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioEnvio', 'IdServicio')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function diagnosticoIngreso()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnosticoIngreso', 'IdDiagnostico')->withDefault();
    }

    public function subClasificacionDiagnostico()
    {
        return $this->belongsTo(SubClasificacionDx::class, 'IdSubClasificacionDx', 'IdSubclasificacionDx')->withDefault();
    }

    public function deleteData()
    {
        $this->anamnesis()->delete();
        return $this->delete();
    }

    public function saveData($request)
    {
        // SIGNOS VITALES
        $this->Tipo = $request->Tipo;
        $this->Presion = $request->Presion;
        $this->Temp = $request->Temp;
        $this->Peso = $request->Peso;
        $this->Talla = $request->Talla;
        $this->Pulso = $request->Pulso;
        $this->Sato2 = $request->Sato2;
        $this->Fc = $request->Fc;
        $this->Fr = $request->Fr;

        // DATOS ATENCION
        $this->IdTipoServicio = $request->IdTipoServicio;
        $this->IdServicio = $request->IdServicio;
        $this->IdServicioEnvio = $request->IdServicioEnvio;
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->IdEmpleado = $request->IdEmpleado;
        $this->IdMotivoAtencion = $request->IdMotivoAtencion;
        $this->IdDiagnosticoIngreso = $request->IdDiagnosticoIngreso;
        $this->IdSubClasificacionDx = $request->IdSubClasificacionDx;

        // PACIENTE
        // $this->SinHistoria = $request->SinHistoria,
        // $this->IdPaciente = $request->IdPaciente,
        $this->IdDocIdentidad = $request->IdDocIdentidad;
        $this->NroDocumento = $request->NroDocumento;
        $this->ApellidosNombres = $request->ApellidosNombres;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->IdTipoSexo = $request->IdTipoSexo;
        $this->Edad = $request->Edad;

        // 'IdAnamnesis',
        // 'IdAtencion',
        // 'IdVisita',

        // ANAMNESIS
        $this->MotivoConsulta = $request->MotivoConsulta;
        $this->TiempoEnfermedad = $request->TiempoEnfermedad;
        $this->Relato = $request->Relato;
        $this->Antecedentes = $request->Antecedentes;
        $this->EFGeneral = $request->EFGeneral;
        $this->EFRespiratorio = $request->EFRespiratorio;
        $this->EFCardiovascular = $request->EFCardiovascular;
        $this->EFAbdomen = $request->EFAbdomen;
        $this->EFNeurologico = $request->EFNeurologico;
        $this->EFGenitorurinario = $request->EFGenitorurinario;
        $this->EFLocomotor = $request->EFLocomotor;
        $this->EFOtros = $request->EFOtros;
        $this->Evolucion = $request->Evolucion;

        $this->save();
        // dd('triaje', $this->toArray());
        return $this;
    }
}
