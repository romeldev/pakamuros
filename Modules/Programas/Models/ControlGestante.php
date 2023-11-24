<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class ControlGestante extends ModelBase {

    protected $table = 'pro_controles_gestantes';

    protected $primaryKey = 'IdControl';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'Filiacion',
        'NroControl',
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
        'IdControl' => 'integer',
        'NroControl' => 'integer',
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

    public $structs = [
        'Filiacion' => [
            'IdEstablecimientoOrigen',
            'IdTipoDocumento',
            'NroDocumento',
            'Direccion',
            'CodSect',
            'IdLocalidad',
            'IdDistrito',
            'Correo',
            'Telefono',
            'CodigoAFiliacionSis',
            'IdTipoOcupacion',
            'Edad',
            'IdGradoInstruccion',
            'AniosAprobados',
            'IdEstadoCivil',
            'PadreRn',
        ],

        'GestacionAnterior' => [
            'Fecha',
            'PartoIntergenAdecuado',
            'LactanciaMaterna',
            'Terminacion',
            'TipoAborto',
            'LugarParto',
            'Captada',
            'ReferidaX',
        ],

        'AntecedentesFamiliares' => [
            'Ninguna',
            'Alergias',
            'EnfHipertensEmb',
            'Epilepsia',
            'Diabetes',
            'EnfCongenitas',
            'Gemelares',
            'Malaria',
            'HipertensionArterial',
            'Hipotiroidismo',
            'Neoplasia',
            'TbcPulmonar',
            'Otros',
        ],

        'AntecedentesPersonales' => [
            'Ninguna',
            'AbortoHabitual',
            'Alcoholismo',
            'AlergiaMedicamentos',
            'Violencia',
            'AsmaBronquial',
            'Cardiopatia',
            'CirugiaPelvUterina',
            'Diabetes',
            'Eclampsia',
            'EnfCongenitas',
            'EnfInfecciosas',
            'Epilepsia',
            'HemorraPostParto',
            'HipertensionArterial',
            'HojaCoca',
            'Infertilidad',
            'Neoplasias',
            'OtrasDrogas',
            'PartoProlog',
            'Preeclampsia',
            'Prematuridad',
            'RetenPlacenta',
            'Tabaco',
            'TbcPulmonar',
            'TranstormMentales',
            'Otros',
        ],

        'AntecedentesObstetricos' => [
            'Gestas',
            'Abortos',
            'Partos',
            'PartosDetalle',
            'Vaginales',
            'Cesareas',
            'NacidosVivos',
            'NacidosMuertos',
            'NacidosViven',
            'NacidosMuerto1',
            'NacidosMuerto2',
            'RnMayorPeso',
        ],

        'VacunasPrevias' => [
            'Rubeola',
            'HepatitisB',
            'PapilomaVirus',
        ],
        
        'PesoTalla' => [
            'Peso',
            'Talla',
        ],

        'Antitetanica' => [
            'NroDosisPrevia',
            'Dosis1Mg',
            'Dosis2Mg',
            'Dosis1Aplic',
            'Dosis2Aplic',
        ],

        'TipoSangre' => [
            'Grupo',
            'Rh',
        ],

        'FumaDrogas' => [
            'NroCigarrosDia',
            'Drogas',
        ],

        'Fum' => [
            'Fecha',
            'Duda',
            'EcoFecha',
            'EcoEgSem',
            'EcoNoAplica',
            'Fpp',
        ],

        'Hosp' => [
            'Fecha',
            'DxCodigo',
            'DxDescripcion',
        ],

        'Emer' => [
            'Fecha',
            'DxCodigo',
            'DxDescripcion',
        ],

        'VioGen' => [
            'Fecha',
            'FichaTamizaje',
            'Violencia',
        ],

        'ExamenFisico' => [
            'Clinico',
            'Mamas',
            'CuelloUterino',
            'Pelvis',
            'Odonto',
        ],
        'ExamenesLab' => [],

        'ControlPrenatal' => [
            'Fecha',
            'EgSem',
            'EgDia',
            'PesoMadre',
            'Temperatura',
            'PresionArterial',
            'PulsoMaterno',
            'AlturaUterina',
            'Situacion',
            'Prestacion',
            'Posicion',
            'Fcf',
            'MovFetal',
            'ProteinuriaCualitativa',
            'Edema',
            'RefrejoOsteotendinoso',
            'ExamenPezon',
            'IndicFierroAcFolico',
            'ConsumoFe',
            'IndicCalcio',
            'IndicAcFolico',
            'OrientConsej',
            'Psicoprofilaxis',
            'EgEcoControl',
            'PerfilBiofisico',
            'FechaCita',
            'VisitaDomiciliaria',
            'PlanParto',
            'Acompaniante',
            'Observaciones',
        ],
    ];

    public function control()
    {
        return $this->belongsTo(Control::class, 'IdControl', 'IdControl');
    }

    public function saveFiliacionAntecedentes($request)
    {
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

    public function saveControlPrenatal($request)
    {
        $this->ControlPrenatal = $request->all();
        $this->save();
        return $this;
    }

    // BLOQUE #1
    public function getFiliacionAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setFiliacionAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getGestacionAnteriorAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setGestacionAnteriorAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getAntecedentesFamiliaresAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setAntecedentesFamiliaresAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getAntecedentesPersonalesAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setAntecedentesPersonalesAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getAntecedentesObstetricosAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setAntecedentesObstetricosAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    // BLOQUE #2
    public function getVacunasPreviasAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setVacunasPreviasAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getPesoTallaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setPesoTallaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getPesoAntitetanicaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setPesoAntitetanicaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getAntitetanicaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setAntitetanicaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getTipoSangreAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setTipoSangreAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getFumaDrogasAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setFumaDrogasAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getFumaDrogaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setFumaDrogaAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getFumAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setFumAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getHospAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setHospAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getEmerAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setEmerAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getVioGenAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setVioGenAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getExamenFisicoAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setExamenFisicoAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }

    public function getControlPrenatalAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        return $this->fillStruct($struct, json_decode($value, true) );
    }
    public function setControlPrenatalAttribute($value)
    {
        $attr = debug_backtrace()[1]['args'][0];
        $struct = $this->structs[$attr];
        $this->attributes[$attr] = json_encode($this->fillStruct($struct, $value));
    }


    protected function fillStruct($struct, $data)
    {
        $result = [];
        foreach ($struct as $key => $attr) {
            $result[$attr] = $data[$attr] ?? null;
        }
        return $result;
    }

    public function calData(Atencion $atencion)
    {

        // Si es el primer control obtener los datos de la atencion y si no obtener datos del control gestante anterior
        $paciente = $atencion->Paciente;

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
            'Autor' => 'Romel',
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

        dd($this);
    }



    
}
