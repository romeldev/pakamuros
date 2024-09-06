<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\ModelEXT;
use App\SIGH\Models\Common\Paciente;
use Modules\Common\Models\Empleado;

class AtencionCe extends ModelEXT {

    protected $table = 'SIGH_EXTERNA.dbo.atencionesCE';

    protected $primaryKey = 'idAtencion';

    public $incrementing = false;

    protected $fillable = [
        'idAtencion',
        'NroHistoriaClinica',
        'CitaDniMedicoJamo',
        'CitaFecha',
        'CitaMedico',
        'CitaServicioJamo',
        'CitaIdServicio',
        'CitaMotivo',
        'CitaExamenClinico',
        'CitaDiagMed',
        'CitaExClinicos',
        'CitaTratamiento',
        'CitaObservaciones',
        'CitaFechaAtencion',
        'CitaIdUsuario',
        'TriajeEdad',
        'TriajePresion',
        'TriajeTalla',
        'TriajeTemperatura',
        'TriajePeso',
        'TriajeFecha',
        'TriajeIdUsuario',
        'TriajePulso',
        'TriajeFrecRespiratoria',
        'CitaAntecedente',
        'TriajePerimCefalico',
        'TriajeFrecCardiaca',
        'TriajeOrigen',
        'Triajelatido',
        'TriajeObservacion',
        'TriajeCanal',
        'TriajeSaturacion',
        'TriajeFechaRegistro',
        'CondicionMaterna',
        'TriajePab',

        'IdEmpleadoAutoriza',

    ];

    protected $casts = [
        'idAtencion' => 'integer',
        'CondicionMaterna' => 'integer',
        'CitaFecha' => 'datetime',
        'CitaFechaAtencion' => 'datetime',
        'TriajeFecha' => 'datetime',
        'TriajeFechaRegistro' => 'datetime',

        'IdEmpleadoAutoriza'=> 'integer',
    ];

    public function getCitaMotivoJsonAttribute()
    {
        $data = json_decode($this->CitaMotivo);
        if($data==null) {
            return (object) [
                'MotivoConsulta' => $this->CitaMotivo
            ];
        }else {
            return $data;
        }
    }

    public function getCitaExamenClinicoJsonAttribute()
    {
        $data = json_decode($this->CitaExamenClinico);
        if($data==null) {
            return (object) [
                'General' => $this->CitaExamenClinico
            ];
        }else {
            return $data;
        }
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'NroHistoriaClinica', 'NroHistoriaClinica')->withDefault();
    }

    public function getImcAttribute()
    {
        if( $this->TriajePeso && $this->TriajeTalla){
            return number_format($this->TriajePeso / (($this->TriajeTalla / 100) ** 2), 2);
        }
    }

    public function empleadoAutoriza()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoAutoriza', 'IdEmpleado')->withDefault();
    }

    public function saveTriaje($request)
    {
        if($this->idAtencion==null){
            $this->idAtencion = $request->IdAtencion;
            $this->NroHistoriaClinica = $request->NroHistoria;
            $this->TriajeFecha = now();
            $this->TriajeEdad = $request->TriajeEdad;

            $atencion = $this->atencion;
            $this->TriajeEdad = $atencion->EdadAnios;
        }

        $this->TriajePresion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->TriajeTalla = $request->Talla;
        $this->TriajeTemperatura = $request->Temperatura;
        $this->TriajePeso = $request->Peso;
        $this->TriajePulso = $request->Pulso;
        $this->TriajeFrecRespiratoria = $request->FrecRespiratoria;
        $this->TriajeFrecCardiaca = $request->FrecCardiaca;
        $this->TriajeSaturacion = $request->SatO2;
       $this->CondicionMaterna = $request->CondicionMaterna;
        // $this->TriajePerimCefalico = $request->TriajePerimCefalico;
        // $this->TriajeOrigen = $request->TriajeOrigen;

        // $paciente = $this->paciente;
        // $paciente->IdCondicionMaterna = $request->IdCondicionMaterna;
        // $paciente->EsGestante = $request->EsGestante;
        // $paciente->save();

        $this->TriajeIdUsuario = auth()->id();
        $this->save();
        // dd('triaje', $this->toArray());

        return $this;
    }

    public function deleteTriaje()
    {
        return $this->delete();
    }

    public function getAnamnesisAttribute() {
        $motivo = (array) $this->CitaMotivoJson;

        $value = "";
        if(trim($motivo['MotivoConsulta']?? null)!==""){
            $value .= "MOTIVO DE CONSULTA: ".trim($motivo['MotivoConsulta']).".\n";
        }
        if(trim($motivo['TiempoEnfermedad']?? null)!==""){
            $value .= "TEMPO DE ENFEMEDAD: ".trim($motivo['TiempoEnfermedad']).".\n";
        }
        if(trim($motivo['Relato']?? null)!==""){
            $value .= "RELATO: ".trim($motivo['Relato']).'.';
        }
        return trim($value);
    }

    public function getExamenFisicoAttribute() {
        $data = (array) $this->CitaExamenClinicoJson;
        $value = "";
        foreach(array_keys($data) as $key)
        {
            if(trim($data[$key])!==""){
                $value .= $key.": ".trim($data[$key]).".\n";
            }
        }
        return trim($value);
    }


    public function getSignosVitalesDescripcionAttribute()
    {
        $parts = [
            'PA: '.$this->TriajePresion.' mmHg',
            'FC: '.$this->TriajeFrecCardiaca.' mmHg',
            'FR: '.$this->TriajeFrecRespiratoria.' l.p.m',
            'SpO₂: '.$this->TriajeSaturacion.' %',
            'T°: '.$this->TriajeTemperatura.' °C',
            'P: '.$this->TriajePeso.' kg',
            'T: '.$this->TriajeTalla.' cm',
        ];

        return implode(' | ', $parts);
    }
}
