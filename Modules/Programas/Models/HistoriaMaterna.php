<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class HistoriaMaterna extends ModelBase {

    protected $table = 'pro_historias_maternas';

    protected $primaryKey = 'IdHistoria';

    public $timestamps = false;

    protected $fillable = [
        'IdPeriodo',
        'Progreso',
        'Filiacion',
        'GestacionAnterior',
        'AntecedentesFamiliares',
        'AntecedentesPersonales',
        'AntecedentesObstetricos',
        'VacunasPrevias',
        'PesoTalla',
        'Antitetanica',
        'TipoSangre',
        'FumaDrogas',
        'Fum',
        'Hosp',
        'Emer',
        'VioGen',
        'ExamenFisico',
        'ExamenesLab',
    ];

    protected $casts = [
        'IdPeriodo' => 'integer',
        'Progreso' => 'integer',
        'Filiacion' => 'array',
        'GestacionAnterior' => 'array',
        'AntecedentesFamiliares' => 'array',
        'AntecedentesPersonales' => 'array',
        'AntecedentesObstetricos' => 'array',
        'VacunasPrevias' => 'array',
        'PesoTalla' => 'array',
        'Antitetanica' => 'array',
        'TipoSangre' => 'array',
        'FumaDrogas' => 'array',
        'Fum' => 'array',
        'Hosp' => 'array',
        'Emer' => 'array',
        'VioGen' => 'array',
        'ExamenFisico' => 'array',
        'ExamenesLab' => 'array',
    ];

    public function programa()
    {
        return $this->belongsTo(Periodo::class, 'IdPeriodo', 'IdPeriodo');
    }

    public function saveFiliacionAntecedentes($request)
    {
        $this->Progreso = $this->Progreso? $this->Progreso: 1;
        $this->Filiacion = $request->Filiacion;
        $this->AntecedentesObstetricos = $request->AntecedentesObstetricos;
        $this->GestacionAnterior = $request->GestacionAnterior;
        $this->AntecedentesFamiliares = $request->AntecedentesFamiliares;
        $this->AntecedentesPersonales = $request->AntecedentesPersonales;
        $this->VacunasPrevias = $request->VacunasPrevias;
        $this->save();
        // dd('filiacionAntecedentes', $this->toArray());
        return $this;
    }

    public function saveDatosBasales($request)
    {
        $this->Progreso = $this->Progreso==1? 2: $this->Progreso;
        $this->PesoTalla = $request->PesoTalla;
        $this->Antitetanica = $request->Antitetanica;
        $this->TipoSangre = $request->TipoSangre;
        $this->FumaDrogas = $request->FumaDrogas;
        $this->Fum = $request->Fum;
        $this->Hosp = $request->Hosp;
        $this->Emer = $request->Emer;
        $this->VioGen = $request->VioGen;
        $this->ExamenFisico = $request->ExamenFisico;
        $this->save();
        // dd('datosBasales', $this->toArray());
        return $this;
    }


    public function calData($IdAtencion)
    {
        $atencion = Atencion::find($IdAtencion);
        $paciente = $atencion->Paciente;

        // Buscar si hay un control materno anterior en el mismo programa
        // $periodoMaternoAnterior = Periodo::where('IdPrograma', Programa::MATERNO)
        //     ->where('IdPaciente', $paciente->IdPaciente)
        //     ->where('IdControl', '<>', $this->IdControl)
        //     ->orderBy('IdControl', 'desc')
        //     ->first();
        $periodoMaternoAnterior = null;

        if($periodoMaternoAnterior){
            dd('hay un periodo materno anterior', $controlMaternoAnterior->toArray());
            // TODO: la edad, establecimiento y codigo de asegurado se toman de los datos de la atencion
        }else {
            $edad = $paciente->FechaNacimiento? $atencion->FechaIngreso->diffInYears($paciente->FechaNacimiento): null;

            $codigoAsegurado = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;

            $filiacion = [
                'IdEstablecimientoOrigen' => $atencion->DatosAdicionales->IdEstablecimientoOrigen,
                'IdTipoDocumento' => $paciente->IdDocIdentidad,
                'NroDocumento' => $paciente->NroDocumento,
                'Direccion' => $paciente->DireccionDomicilio,
                'CodSect' => null,
                'IdLocalidad' => $paciente->IdCentroPobladoDomicilio,
                'IdDistrito' => $paciente->IdDistritoDomicilio,
                'Correo' => null,
                'Telefono' => $paciente->Telefono,
                'CodigoAFiliacionSis' => $codigoAsegurado,
                'IdTipoOcupacion' => $paciente->IdTipoOcupacion,
                'Edad' => $edad,
                'IdGradoInstruccion' => $paciente->IdGradoInstruccion,
                'AniosAprobados' => null,
                'IdEstadoCivil' => $paciente->IdEstadoCivil,
                'PadreRn' => null,
            ];
            $this->Filiacion = $filiacion;

            $antecedentesFamiliares = [
                'Otros' => $paciente->DatosAdicionales->antecedFamiliar,
            ];
            $this->AntecedentesFamiliares = $antecedentesFamiliares;

            $AntecedentesObstetricos = [
                'Otros' => $paciente->DatosAdicionales->antecedObstetrico,
            ];
            $this->AntecedentesObstetricos = $AntecedentesObstetricos;
        }

        return $this;
    }

}
