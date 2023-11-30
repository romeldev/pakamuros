<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;

class Periodo extends ModelBase {

    protected $table = 'pro_periodos';

    protected $primaryKey = 'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'IdPrograma',
        'FechaApertura',
        'FechaCierre',
        'IdAtencionApertura',
        'IdAtencionCierre',
        'IdPaciente',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdAtencionApertura' => 'integer',
        'IdAtencionCierre' => 'integer',
        'IdPaciente' => 'integer',
    ];

    public function historiaMaterna()
    {
        return $this->hasOne(HistoriaMaterna::class, 'IdPeriodo', 'IdPeriodo')->withDefault();
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'IdPrograma', 'IdPrograma');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function atencionApertura()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionApertura', 'IdAtencion');
    }

    public function atencionCierre()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionCierre', 'IdAtencion');
    }

    public function controles()
    {
        return $this->hasMany(Control::class, 'IdPeriodo', 'IdPeriodo');
    }

    public function saveData($request)
    {
        $this->IdPrograma = $request->IdPrograma;
        $this->FechaApertura = $request->FechaApertura;
        $this->FechaCierre = $request->FechaCierre;
        $this->IdAtencionApertura = $request->IdAtencionApertura;
        $this->IdAtencionCierre = $request->IdAtencionCierre;
        $this->IdPaciente = $request->IdPaciente;
        $this->save();

        if($this->HistoriaMaterna->IdHistoria===null) $this->crearHistoriaMaterna();
        return $this;
    }

    public function crearHistoriaMaterna()
    {
        $periodoAnterior = Periodo::where('IdPrograma', Programa::MATERNO)
            ->where('IdPaciente', $this->IdPaciente)
            ->where('IdPeriodo', '<>', $this->IdPeriodo)
            ->orderBy('IdPeriodo', 'desc')
            ->first();

        if($periodoAnterior){
            dd('TODO: copiar los gestancion anterior, atecendentes familiares, personales, vacunas, antitetania, tipo sangre');
        }else {
            if($this->Paciente->DatosAdicionales->antecedFamiliar) {
                $this->HistoriaMaterna->AntecedentesFamiliares = [
                    'Otros' => $this->Paciente->DatosAdicionales->antecedFamiliar,
                ];
            }
        
            if($this->Paciente->DatosAdicionales->antecedObstetrico) {
                $this->HistoriaMaterna->AntecedentesObstetricos = [
                    'Otros' => $this->Paciente->DatosAdicionales->antecedObstetrico,
                ];
            }
        }

        // La filiacion se copia de la atencion y del paciente
        $edad = $this->Paciente->FechaNacimiento? $this->AtencionApertura->FechaIngreso->diffInYears($this->Paciente->FechaNacimiento): null;
        $codigoAsegurado = $this->AtencionApertura->DatosAdicionales->SisFiliacion->CodigoAsegurado;

        $this->HistoriaMaterna->Filiacion = [
            'IdEstablecimientoOrigen' => $this->AtencionApertura->DatosAdicionales->IdEstablecimientoOrigen,
            'IdTipoDocumento' => $this->Paciente->IdDocIdentidad,
            'NroDocumento' => $this->Paciente->NroDocumento,
            'Direccion' => $this->Paciente->DireccionDomicilio,
            'CodSect' => null,
            'IdLocalidad' => $this->Paciente->IdCentroPobladoDomicilio,
            'IdDistrito' => $this->Paciente->IdDistritoDomicilio,
            'Correo' => null,
            'Telefono' => $this->Paciente->Telefono,
            'CodigoAfiliacionSis' => $codigoAsegurado,
            'IdTipoOcupacion' => $this->Paciente->IdTipoOcupacion,
            'Edad' => $edad,
            'IdGradoInstruccion' => $this->Paciente->IdGradoInstruccion,
            'AniosAprobados' => null,
            'IdEstadoCivil' => $this->Paciente->IdEstadoCivil,
            'PadreRn' => null,

            'EstablecimientoOrigen' => $this->AtencionApertura->DatosAdicionales->EstablecimientoOrigen->Nombre,
            'Distrito' => $this->Paciente->DistritoDomicilio->Descripcion, 
        ];

        $this->HistoriaMaterna->save();

        return $this->historiaMaterna;
    }
}
