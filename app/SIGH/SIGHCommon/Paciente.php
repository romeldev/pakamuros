<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\CentroPoblado;
use App\SIGH\SIGHMaster\Distrito;
use App\SIGH\SIGHMaster\DocIdentidad;
use App\SIGH\SIGHMaster\Edad;
use App\SIGH\SIGHMaster\EstadoCivil;
use App\SIGH\SIGHMaster\Etnia;
use App\SIGH\SIGHMaster\GradoInstruccion;
use App\SIGH\SIGHMaster\Idioma;
use App\SIGH\SIGHMaster\Ocupacion;
use App\SIGH\SIGHMaster\Pais;
use App\SIGH\SIGHMaster\Procedencia;
use App\SIGH\SIGHMaster\Sexo;
use App\SIGH\SIGHMaster\TipoNumeracionHistoria;
use sghTipoNumeracionDeNroHistoria;

class Paciente extends ModelSIGH {

    protected $table = 'Pacientes';

    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'NroDocumento',
        'Telefono',
        'DireccionDomicilio',
        'Autogenerado',
        'IdTipoSexo',
        'IdProcedencia',
        'IdGradoInstruccion',
        'IdEstadoCivil',
        'IdDocIdentidad',
        'IdTipoOcupacion',
        'IdCentroPobladoNacimiento',
        'IdCentroPobladoDomicilio',
        'NombrePadre',
        'NombreMadre',
        'NroHistoriaClinica',
        'IdTipoNumeracion',
        'IdCentroPobladoProcedencia',
        'Observacion',
        'IdPaisDomicilio',
        'IdPaisProcedencia',
        'IdPaisNacimiento',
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
        'madreTipoDocumento' => 'integer',

        'IdCentroPobladoDomicilio' => 'integer',
        'IdCentroPobladoNacimiento' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdProcedencia' => 'integer',
        'IdGradoInstruccion' => 'integer',
        'IdEstadoCivil' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoOcupacion' => 'integer',
        'IdCentroPobladoNacimiento' => 'integer',
        'IdCentroPobladoDomicilio' => 'integer',
        'IdTipoNumeracion' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
        'IdPaisDomicilio' => 'integer',
        'IdPaisProcedencia' => 'integer',
        'IdPaisNacimiento' => 'integer',
        'IdDistritoProcedencia' => 'integer',
        'IdDistritoDomicilio' => 'integer',
        'IdDistritoNacimiento' => 'integer',
        'IdEtnia' => 'integer',
        'IdIdioma' => 'integer',
    ];


    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SeguroSegundo,
        ]));
    }

    public function getEdadTextAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        }else if($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        }else if($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        }else if($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getIdTipoEdadAttribute()
    {
        if(!$this->FechaNacimiento) return null;
        $years = $this->FechaNacimiento->diff(now())->format('%y');
        if($years > 0){
            return Edad::YEARS;
        }else{
            $months = $this->FechaNacimiento->diff(now())->format('%m');
            if($months > 0) {
                return Edad::MONTHS;
            }else {
                $days = $this->FechaNacimiento->diff(now())->format('%d');
                if($days > 0) {
                    return Edad::DAYS;
                }else {
                    return Edad::HOURS;
                }
            }
        }
    }

    public function getEdadAttribute()
    {
        if(!$this->FechaNacimiento) return null;

        $IdTipoEdad = $this->IdTipoEdad;

        if($IdTipoEdad == Edad::YEARS) {
            return $this->FechaNacimiento->diff(now())->format('%y');
        }else if($IdTipoEdad == Edad::MONTHS) {
            return $this->FechaNacimiento->diff(now())->format('%m');
        }else if($IdTipoEdad == Edad::DAYS) {
            return $this->FechaNacimiento->diff(now())->format('%d');
        }else if($IdTipoEdad == Edad::HOURS) {
            return $this->FechaNacimiento->diff(now())->format('%h');
        }

        return null;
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
        return $this->belongsTo(HistoriaClinica::class, 'NroHistoriaClinica', 'NroHistoriaClinica')->withDefault();
    }

    public function tipoNumeracion()
    {
        return $this->belongsTo(TipoNumeracionHistoria::class, 'IdTipoNumeracion', 'IdTipoNumeracion')->withDefault();
    }

    public function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdDocIdentidad', 'IdDocIdentidad')->withDefault();
    }

    public function datosAdicionales()
    {
        return $this->hasOne(PacienteDatosAdd::class, 'idPaciente', 'IdPaciente')->withDefault();
    }

    public function sunasaPacienteHistorico() {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente');
    }

    public function sunasa() {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente')->withDefault();
    }

    public function paisProcedencia()
    {
        return $this->belongsTo(Pais::class, 'IdPaisProcedencia', 'IdPais')->withDefault();
    }

    public function paisNacimiento()
    {
        return $this->belongsTo(Pais::class, 'IdPaisNacimiento', 'IdPais')->withDefault();
    }

    public function paisDomicilio()
    {
        return $this->belongsTo(Pais::class, 'IdPaisDomicilio', 'IdPais')->withDefault();
    }

    public function distritoProcedencia()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoProcedencia', 'IdDistrito')->withDefault();
    }

    public function distritoNacimiento()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoNacimiento', 'IdDistrito')->withDefault();
    }

    public function distritoDomicilio()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoDomicilio', 'IdDistrito')->withDefault();
    }

    public function centroPobladoProcedencia()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoProcedencia', 'IdCentroPoblado')->withDefault();
    }

    public function centroPobladoNacimiento()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoNacimiento', 'IdCentroPoblado')->withDefault();
    }

    public function centroPobladoDomicilio()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoDomicilio', 'IdCentroPoblado')->withDefault();
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'codetni')->withDefault();
    }

    public function idioma()
    {
        return $this->belongsTo(Idioma::class, 'IdIdioma', 'IdIdioma')->withDefault();
    }

    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class, 'IdEstadoCivil', 'IdEstadoCivil')->withDefault();
    }

    public function ocupacion()
    {
        return $this->belongsTo(Ocupacion::class, 'IdTipoOcupacion', 'IdTipoOcupacion')->withDefault();
    }

    public function procedencia()
    {
        return $this->belongsTo(Procedencia::class, 'IdProcedencia', 'IdProcedencia')->withDefault();
    }

    public function gradoInstruccion()
    {
        return $this->belongsTo(GradoInstruccion::class, 'IdGradoInstruccion', 'IdGradoInstruccion')->withDefault();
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

    public function saveData($request)
    {
        $new = !$this->IdPaciente;
        // DATOS HISTORIA
        $this->IdDocIdentidad = $request['IdDocIdentidad'];
        $this->NroDocumento = $request['NroDocumento'];
        $this->NroHistoriaClinica = $request['NroHistoriaClinica'];
        $this->IdTipoNumeracion = $request['IdTipoNumeracion'];

        // DATOS PACIENTE
        $this->ApellidoPaterno = $request['ApellidoPaterno'];
        $this->ApellidoMaterno = $request['ApellidoMaterno'];
        $this->PrimerNombre = $request['PrimerNombre'];
        $this->SegundoNombre = $request['SegundoNombre'];
        $this->TercerNombre = $request['TercerNombre'];
        $this->FechaNacimiento = $request['FechaNacimiento'];
        $this->IdTipoSexo = $request['IdTipoSexo'];
        $this->NroOrdenHijo = $request['NroOrdenHijo'];
        $this->IdEtnia = $request['IdEtnia'];
        $this->IdIdioma = $request['IdIdioma'];
        $this->Observacion = $request['Observacion'];
        $this->IdEstadoCivil = $request['IdEstadoCivil'];
        $this->IdGradoInstruccion = $request['IdGradoInstruccion'];
        $this->Telefono = $request['Telefono'];
        $this->IdProcedencia = $request['IdProcedencia'];
        $this->IdTipoOcupacion = $request['IdTipoOcupacion'];
        $this->Email = $request['Email'];
        $this->NombrePadre = $request['NombrePadre'];

        // DATOS MADRE TUTOR
        $this->madreTipoDocumento = $request['madreTipoDocumento'];
        $this->madreDocumento = $request['madreDocumento'];
        $this->madreApellidoPaterno = $request['madreApellidoPaterno'];
        $this->madreApellidoMaterno = $request['madreApellidoMaterno'];
        $this->madrePrimerNombre = $request['madrePrimerNombre'];
        $this->madreSegundoNombre = $request['madreSegundoNombre'];

        // DATOS UBIGEO
        $this->IdPaisDomicilio = $request['IdPaisDomicilio'];
        $this->IdDistritoDomicilio = $request['IdDistritoDomicilio'];
        $this->IdCentroPobladoDomicilio = $request['IdCentroPobladoDomicilio'];
        $this->DireccionDomicilio = $request['DireccionDomicilio'];

        $this->IdPaisProcedencia = $request['IdPaisProcedencia'];
        $this->IdDistritoProcedencia = $request['IdDistritoProcedencia'];
        $this->IdCentroPobladoProcedencia = $request['IdCentroPobladoProcedencia'];

        $this->IdPaisNacimiento = $request['IdPaisNacimiento'];
        $this->IdDistritoNacimiento = $request['IdDistritoNacimiento'];
        $this->IdCentroPobladoNacimiento = $request['IdCentroPobladoNacimiento'];
        $this->Autogenerado = $this->makeAutogenerado();

        $this->save();

        // DATOS ADICIONALES
        $datosAdicionales = $this->saveDatosAdicionales();

        // HISTORIA CLINICA
        if($new || !$this->historia)  $historia = $this->saveHistoria($request);

        // SUNASA
        $sunasa = $this->saveSunasa($request);


        Auditoria::AgregarV(auth()->id(), "A", $this->IdPaciente, "Pacientes", "0", deviceName(), "");      // 'ListBarItems.idListItem

        // dd([
        //     'paciente' => $this->toArray(),
        //     'historia' => $historia->toArray(),
        //     'datosAdicionales' => $datosAdicionales->toArray(),
        //     'sunasa' => $sunasa->toArray(),
        // ]);
        return $this;
    }

    public function saveDatosAdicionales()
    {
        $datosAdicionales = $this->datosAdicionales?? new PacienteDatosAdd();
        $datosAdicionales->idPaciente = $this->IdPaciente;
        $datosAdicionales->FNacimientoCalculada = 0;
        $datosAdicionales->save();
        return $datosAdicionales;
    }

    public function saveHistoria($request)
    {
        dd('guardar historia');

        $historia = $this->historia?? new HistoriaClinica();
        // dd('historia', $historia->toArray());

        $historia->IdPaciente = $this->IdPaciente;

        $historia->IdTipoNumeracion  = $this->IdTipoNumeracion;
        if( $historia->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
            if( Parametro::select(287) == "S"){ //'Requerimiento INSNSB, Actualizado por FCV 30032015
                $historia->NroHistoriaClinica = $this->NroDocumento;
            }else{
                $historia->NroHistoriaClinica = GeneradorNroHistoriaClinica::generate($this->IdTipoNumeracion);
            }
        }

        if( $historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
            throw new \Exception("La opcion de Historias Recicladas aun no esta implementada", 501);
        }

        $historia->FechaCreacion = $request->FechaCreacion?? now();
        $historia->FechaPasoAPasivo = 0;
        $historia->IdEstadoHistoria = 1;
        $historia->idTipoHistoria = 1;

        if( in_array($historia->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada
        ])){
            $historia->save();
            // dd('historia', $historia->toArray());
        }else {
            throw new Exception("No se guarda historia para el tipo de numeracion", 500);
        }

        // Actualiza NroHistoria en el paciente
        $this->NroHistoriaClinica = $historia->NroHistoriaClinica;
        $this->save();
        return $historia;
    }

    public function saveSunasa($request)
    {
        $sunasa = $this->sunasa?? new SunasaPacienteHistorico();

        $sunasa->idPaciente = $this->IdPaciente;

        $sunasa->AnteriorIdTipoDocumentoAsegurado = $request['sunasa.DocumentoAnterior'];
        $sunasa->AnteriorNroDocumentoAsegurado = $request['sunasa.NroDocumentoAnterior'];
        $sunasa->ApellidoCasada = $request['sunasa.ApellidoCasada'];
        $sunasa->CodigoEstablecimientoIAFA = $request['sunasa.CodigoEstablecimientoIAFA'];
        $sunasa->CodigoEstablecimientoRENAES = $request['sunasa.CodigoEstablecimientoRENAES'];
        $sunasa->CodigoIAFA = $request['sunasa.CodigoIAFA'];
        $sunasa->DNIusarioOperacion = $request['sunasa.DNIusarioOperacion'];
        $sunasa->EstadoDelSeguro = $request['sunasa.EstadoDelSeguro'];

        $sunasa->FechaEnvio = $request['sunasa.FechaEnvio'];
        $sunasa->FechaFinalAfiliacion = $request['sunasa.FechaFinalAfiliacion'];
        $sunasa->FechaInicioAfiliacion = $request['sunasa.FechaInicioAfiliacion'];

        $sunasa->IdAfiliacion = $request['sunasa.IdAfiliacion'];
        $sunasa->idOperacion = $request['sunasa.idOperacion'];
        $sunasa->idPaisTitular = $request['sunasa.idPaisTitular'];
        $sunasa->idParentesco = $request['sunasa.idParentesco'];
        $sunasa->idRegimen = $request['sunasa.idRegimen'];
        $sunasa->idTipoDocumentoTitular = $request['sunasa.idTipoDocumentoTitular'];
        $sunasa->NroCarnetIdentidad = $request['sunasa.NroCarnetIdentidad'];
        $sunasa->NroDocumentoTitular = $request['sunasa.NroDocumentoTitular'];

        if( trim($request['sunasa.ProductoPlan1'])!="" && trim($request['sunasa.ProductoPlan2'])!="" ){
            $sunasa->ProductoYplan = substr("     ".$request['sunasa.ProductoPlan1'], -3) . $request['sunasa.ProductoPlan2'];
        }

        $sunasa->RUCempleador = $request['sunasa.RUCempleador'];

        if( trim($request['sunasa.NroAfiliacion1'])!="" && trim($request['sunasa.NroAfiliacion2'])!="" && trim($request['sunasa.NroAfiliacion3'])!="" ){
            $sunasa->SisNroAfiliacion = $request['sunasa.NroAfiliacion1'].'-'.$request['sunasa.NroAfiliacion2'].'-'.$request['sunasa.NroAfiliacion3'];
        }

        $sunasa->SisSepelioDni = $request['sunasa.SisSepelioDni'];
        $sunasa->SisSepelioFnacimiento = $request['sunasa.SisSepelioFnacimiento'];
        $sunasa->SisSepelioSexo = $request['sunasa.SisSepelioSexo'];
        $sunasa->ValidacionRegIdentidad = $request['sunasa.ValidacionRegIdentidad'];

        $sunasa->YaNoTieneSeguro = true;
        // .NuevoSeguro = chkNuevoSeguro.Value      'No se graba en la BD
        // If mi_Opcion = sghModificar Then
        //    If mb_YaNoTieneSeguroUltimoRegistroGrabado = False And chkNoTieneSeguro.Value = 1 Then
        //       .NuevoSeguro = True
        //    End If
        // End If
        $sunasa->save();
        return $sunasa;
    }
}
