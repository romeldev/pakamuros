<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class RQSeguimiento extends ModelBase
{
    protected $table = 'CqxRQSeguimientos';
    public $primaryKey = 'IdSeguimiento';

    protected $fillable = [
        'IdTipo',
        'IdCuenta',
        'IdPaciente',
        'IdEspecialidadMed',
        'IdEspecialidadQX',
        'IdDiagnostico',
        'IdProcedimiento',
        'IdTipoRiesgoCardio',
        'IdTipoRiesgoEndocrino',
        'IdTipoRiesgoNeumo',
        'IdTipoRiesgo',
        'Apto',
        'ProtesisDental',
        'DescripcionEKG',
        'IdPlanAnestesico',
        'Indicaciones',
        'ASA',
    ];

    protected $casts = [
        'IdTipo' => 'integer',
        'IdCuenta' => 'integer',
        'IdPaciente' => 'integer',
        'IdEspecialidadMed' => 'integer',
        'IdEspecialidadQX' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdProcedimiento' => 'integer',
        'IdTipoRiesgoCardio' => 'integer',
        'IdTipoRiesgoEndocrino' => 'integer',
        'IdTipoRiesgoNeumo' => 'integer',
        'IdTipoRiesgo' => 'integer',
        'Apto' => 'boolean',
        'ProtesisDental' => 'boolean',
        'IdPlanAnestesico' => 'integer',
    ];

    public function getIndicacionesAttribute($value)
    {
        if (is_null($value)) return null;
        return json_decode($value);
    }

    public function setIndicacionesAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['Indicaciones'] = [''];
            return;
        } else {
            $this->attributes['Indicaciones'] = json_encode($value);
        }
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuenta', 'IdCuentaAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function tipo()
    {
        return $this->hasOne(RQTipo::class, 'IdTipo', 'IdTipo')->withDefault();
    }

    public function fisico()
    {
        return $this->hasOne(RQExamenFisico::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function laboratorio()
    {
        return $this->hasOne(RQExameneLaboratorio::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function antecedente()
    {
        return $this->hasOne(RQAntecedente::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function tipoRiesgo()
    {
        return $this->hasOne(RQTipoRiesgo::class, 'IdTipoRiesgo', 'IdTipoRiesgo')->withDefault();
    }

    public function especialidadMedica()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadMed', 'IdEspecialidad');
    }

    public function especialidadQX()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidadQX', 'IdEspecialidad');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico');
    }

    public function procedimiento()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProcedimiento', 'IdProducto');
    }

    public function saveData($data)
    {
        $this->IdTipo = $data['IdTipo'] ?? 1;
        $this->IdCuenta = $data['IdCuenta'];
        $this->IdPaciente = $data['IdPaciente'];
        $this->IdEspecialidadMed = $data['IdEspecialidadMed'];
        $this->IdEspecialidadQX = $data['IdEspecialidadQX'];
        $this->IdDiagnostico = $data['IdDiagnostico'];
        $this->IdProcedimiento = $data['IdProcedimiento'];
        $this->IdTipoRiesgo = $data['IdTipoRiesgo'];
        $this->Apto = $data['Apto'];
        $this->DescripcionEKG = $data['DescripcionEKG'];
        $this->Indicaciones = $data['Indicaciones'];
        //anesteologico
        $this->IdTipoRiesgoCardio = $data['IdTipoRiesgoCardio'] ?? null;
        $this->IdTipoRiesgoEndocrino = $data['IdTipoRiesgoEndocrino'] ?? null;
        $this->IdTipoRiesgoNeumo = $data['IdTipoRiesgoNeumo'] ?? null;
        $this->IdPlanAnestesico = $data['IdPlanAnestesico'] ?? null;
        $this->ASA = $data['ASA'] ?? null;
        $this->ProtesisDental = $data['ProtesisDental'] ?? null;
        $this->save();
        //examen fisico
        $this->fisico->General = $data['EF']['General'];
        $this->fisico->Cardiovascular = $data['EF']['Cardiovascular'];
        $this->fisico->Neurologico = $data['EF']['Neurologico'];
        $this->fisico->Locomotor = $data['EF']['Locomotor'];
        $this->fisico->Respiratorio = $data['EF']['Respiratorio'];
        $this->fisico->Abdomen = $data['EF']['Abdomen'];
        $this->fisico->Genitourinario = $data['EF']['Genitourinario'];
        $this->fisico->Otros = $data['EF']['Otros'];
        $this->fisico->save();
        //antecedente
        $this->antecedente->Quirurgicos = $data['Antecedentes']['Quirurgicos'];
        $this->antecedente->Alergicos = $data['Antecedentes']['Alergicos'];
        $this->antecedente->Patologicos = $data['Antecedentes']['Patologicos'];
        $this->antecedente->Obstetricos = $data['Antecedentes']['Obstetricos'];
        $this->antecedente->Familiares = $data['Antecedentes']['Familiares'];
        $this->antecedente->Otros = $data['Antecedentes']['Otros'];
        $this->antecedente->save();
        //laboratorio
        $this->laboratorio->Hemoglobina = $data['Laboratorio']['Hemoglobina'];
        $this->laboratorio->Hematocrito = $data['Laboratorio']['Hematocrito'];
        $this->laboratorio->Plaquetas = $data['Laboratorio']['Plaquetas'];
        $this->laboratorio->GrupoSanguineo = $data['Laboratorio']['GrupoSanguineo'];
        $this->laboratorio->FactorRH = $data['Laboratorio']['FactorRH'];
        $this->laboratorio->TiempoProtrombina = $data['Laboratorio']['TiempoProtrombina'];
        $this->laboratorio->TiempoTromboplastina = $data['Laboratorio']['TiempoTromboplastina'];
        $this->laboratorio->INR = $data['Laboratorio']['INR'];
        $this->laboratorio->Glucosa = $data['Laboratorio']['Glucosa'];
        $this->laboratorio->Urea = $data['Laboratorio']['Urea'];
        $this->laboratorio->Creatinina = $data['Laboratorio']['Creatinina'];
        $this->laboratorio->Sodio = $data['Laboratorio']['Sodio'];
        $this->laboratorio->Potasio = $data['Laboratorio']['Potasio'];
        $this->laboratorio->Cloro = $data['Laboratorio']['Cloro'];
        $this->laboratorio->VIH = $data['Laboratorio']['VIH'];
        $this->laboratorio->HepatitisB = $data['Laboratorio']['HepatitisB'];
        $this->laboratorio->Sifilis = $data['Laboratorio']['Sifilis'];
        $this->laboratorio->Otros = $data['Laboratorio']['Otros'];
        $this->laboratorio->save();

        return $this;
    }
}
