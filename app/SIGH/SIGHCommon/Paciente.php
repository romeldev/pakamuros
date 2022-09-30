<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class Paciente extends ModelSIGH {

    protected $table = 'Pacientes';
    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'IdPaisNacimiento',
        'ApellidoMaterno',
        'DireccionDomicilio',
        'Observacion',
        'IdTipoNumeracion',
        'IdPaisProcedencia',
        'IdPaciente',
        'ApellidoPaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'NroDocumento',
        'Telefono',
        'Autogenerado',
        'IdTipoSexo',
        'IdProcedencia',
        'IdGradoInstruccion',
        'IdEstadoCivil',
        'IdDocIdentidad',
        'IdTipoOcupacion',
        'IdCentroPobladoDomicilio',
        'NombrePadre',
        'NombreMadre',
        'IdPaisDomicilio',
        'NroHistoriaClinica',
        'IdCentroPobladoNacimiento',
        'IdCentroPobladoProcedencia',
        'IdDistritoProcedencia',
        'IdDistritoDomicilio',
        'IdDistritoNacimiento',
        'FichaFamiliar',
        'IdEtnia',
        'GrupoSanguineo',
        'FactorRh',
        'UsoWebReniec',
        'IdIdioma',
        'Email',
        'madreDocumento',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'NroOrdenHijo',
        'madreTipoDocumento',
        'Sector',
        'Sectorista',
    ];

    protected $casts = [
        'FechaNacimiento' => 'datetime',
        
        'IdCentroPobladoDomicilio' => 'integer',
        'IdCentroPobladoNacimiento' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
    ];
    

    public function getApellidosNombresAttribute()
    {
        return implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SeguroSegundo,
        ]);
    }

    public function makeAutogenerado()
    {
        return Autogenerado::make(
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre?? "",
            $this->IdTipoSexo,
            $this->FechaNacimiento
        );
    }

    public function historia()
    {
        return $this->belongsTo(HistoriaClinica::class, 'NroHistoriaClinica', 'NroHistoriaClinica');
    }

    public function tipoNumeracionHistoria()
    {
        return $this->belongsTo(TipoNumeracionHistoria::class, 'IdTipoNumeracion', 'IdTipoNumeracion');
    }

    public function datosAdicionales()
    {
        return $this->hasOne(PacienteDatosAdd::class, 'idPaciente', 'IdPaciente');
    }

    public function sunasaPacienteHistorico() {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente');
    }

    public function sunasa() {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente');
    }

    public function verificarRepetidos()
    {
        $otroPaciente = Paciente::where([
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            ['IdPaciente', '<>', $this->IdPaciente],
        ])->first();

        if($otroPaciente){
            return "Ya existe el Nro Historia Clínica: ".$otroPaciente->first()->NroHistoriaClinica;
        }else{
            $otroPaciente = Paciente::where([
                ['Autogenerado', $this->Autogenerado],
                ['IdPaciente', '<>', $this->IdPaciente],
            ])->first();

            if($otroPaciente){
                return 'El  Nro Historia del  Paciente: '.$otroPaciente->IdPaciente.' tiene el mismo Autogenerado (APat,AMat,Pnom,Snom,Nacim,Sexo)';
            }
        }
        return null;
    }
}
