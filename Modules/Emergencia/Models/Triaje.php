<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\Empleado;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHMaster\SubClasificacionDx;
use Illuminate\Support\Facades\Storage;

class Triaje extends ModelBase {

    protected $table = "em_triajes";

    protected $primaryKey = 'IdTriaje';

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
        'SeEnviaAServicio',
        'IdServicioEnvio',
        'IdOrigenAtencion',
        'IdTipoGravedad',
        'IdEmpleado',
        'IdMotivoAtencion',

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

        'IdSiaSis',
        'CodigoEstablAdscripcion',
        'Foto',
    ];

    protected $casts = [
        'SeEnviaAServicio' => 'boolean',
        'IdTipoServicio' => 'integer',
        'IdServicio' => 'integer',
        'IdServicioEnvio' => 'integer',
        'IdOrigenAtencion' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdEmpleado' => 'integer',
        'IdMotivoAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdAnamnesis' => 'integer',
        'IdAtencion' => 'integer',
        'IdVisita' => 'integer',
    ];

    public function getFotoB64Attribute() {

        if( $this->Foto ){
            $contents = Storage::disk('local')->get($this->Foto);
            $base64 = base64_encode($contents);
            return 'data:image/jpeg;base64,'.$base64;
        }
        return null;
    }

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

    public function triajeDiagnosticos()
    {
        return $this->hasMany(TriajeDiagnostico::class, 'IdTriaje', 'IdTriaje');
    }

    public function deleteData()
    {
        $this->deleteFoto();
        $this->triajeDiagnosticos()->delete();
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
        $this->SeEnviaAServicio = $request->SeEnviaAServicio;
        $this->IdServicioEnvio = $request->SeEnviaAServicio? $request->IdServicioEnvio: null;
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->IdEmpleado = $request->IdEmpleado;
        $this->IdMotivoAtencion = $request->IdMotivoAtencion;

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

        $this->IdSiaSis = $request->IdSiaSis;
        $this->CodigoEstablAdscripcion = $request->CodigoEstablAdscripcion;

        $this->save();

        $this->saveFoto($request->Foto);

        $this->saveDiagnosticos($request->diagnosticos);
        // dd('triaje', $this->toArray());
        return $this;
    }

    public function saveFoto($foto)
    {
        $this->deleteFoto();
        if($foto) {
            $filepath = "triaje/$this->IdTriaje.png";
            Storage::disk('local')->put($filepath, file_get_contents($foto));
            $this->update(['Foto' => $filepath]);
        }
    }

    public function deleteFoto()
    {
        if( $this->Foto ){
            $x = Storage::disk('local')->delete($this->Foto);
        }
        $this->update(['Foto' => null]);
    }

    public function saveDiagnosticos($items)
    {
        $this->triajeDiagnosticos()->delete();

        $triajeDiagnosticos = collect($items)->map(function($row){
            return new TriajeDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
            ]);
        });

        $this->triajeDiagnosticos()->saveMany($triajeDiagnosticos);
        $this->load('triajeDiagnosticos');
    }
}
