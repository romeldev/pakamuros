<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Auditoria;
use App\SIGH\SIGHCommon\GeneradorNroHistoriaClinica;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\Parametro;
use sghTipoNumeracionDeNroHistoria;

class PacienteAdmin extends Paciente {

    public $isNew = false;

    public function saveData($request)
    {
        $this->isNew = !$this->IdPaciente;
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
        // dd('paciente', $this->toArray());
        // DATOS ADICIONALES
        $this->saveDatosAdicionales();

        // HISTORIA CLINICA
        if($this->isNew || !$this->historia) $this->saveHistoria($request);

        // SUNASA
        $this->saveSunasa($request);

        Auditoria::AgregarV(auth()->id(), "A", $this->IdPaciente, "Pacientes", "0", deviceName(), "");      // 'ListBarItems.idListItem
        // dd('atencion success', $this->toArray());
        return $this;
    }

    public function saveDatosAdicionales()
    {
        $this->datosAdicionales->FNacimientoCalculada = 0;
        $this->datosAdicionales->save();
        // dd('datosAdicionales', $this->datosAdicionales->toArray());
        return $this->datosAdicionales;
    }

    public function saveHistoria($request)
    {
        $this->historia->IdPaciente = $this->IdPaciente;
        $this->historia->IdTipoNumeracion  = $this->IdTipoNumeracion;
        if( $this->historia->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
            if( Parametro::select(287) == "S"){ //'Requerimiento INSNSB, Actualizado por FCV 30032015
                $this->historia->NroHistoriaClinica = $this->NroDocumento;
            }else{
                $this->historia->NroHistoriaClinica = GeneradorNroHistoriaClinica::generate($this->IdTipoNumeracion);
            }
        }

        if( $this->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
            throw new \Exception("La opcion de Historias Recicladas aun no esta implementada", 501);
        }

        $this->historia->FechaCreacion = $request->FechaCreacion?? now();
        $this->historia->FechaPasoAPasivo = 0;
        $this->historia->IdEstadoHistoria = 1;
        $this->historia->idTipoHistoria = 1;

        if( in_array($this->historia->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada
        ])){
            $this->historia->save();
            // dd('historia', $historia->toArray());
        }else {
            throw new Exception("No se guarda historia para el tipo de numeracion", 500);
        }

        // Actualiza NroHistoria en el paciente
        $this->NroHistoriaClinica = $this->historia->NroHistoriaClinica;
        $this->save();
        return $this->historia;
    }

    public function saveSunasa($request)
    {
        // $this->sunasa->idPaciente = $this->IdPaciente;

        $this->sunasa->AnteriorIdTipoDocumentoAsegurado = $request['sunasa.DocumentoAnterior'];
        $this->sunasa->AnteriorNroDocumentoAsegurado = $request['sunasa.NroDocumentoAnterior'];
        $this->sunasa->ApellidoCasada = $request['sunasa.ApellidoCasada'];
        $this->sunasa->CodigoEstablecimientoIAFA = $request['sunasa.CodigoEstablecimientoIAFA'];
        $this->sunasa->CodigoEstablecimientoRENAES = $request['sunasa.CodigoEstablecimientoRENAES'];
        $this->sunasa->CodigoIAFA = $request['sunasa.CodigoIAFA'];
        $this->sunasa->DNIusarioOperacion = $request['sunasa.DNIusarioOperacion'];
        $this->sunasa->EstadoDelSeguro = $request['sunasa.EstadoDelSeguro'];
        $this->sunasa->FechaEnvio = $request['sunasa.FechaEnvio'];
        $this->sunasa->FechaFinalAfiliacion = $request['sunasa.FechaFinalAfiliacion'];
        $this->sunasa->FechaInicioAfiliacion = $request['sunasa.FechaInicioAfiliacion'];
        $this->sunasa->IdAfiliacion = $request['sunasa.IdAfiliacion'];
        $this->sunasa->idOperacion = $request['sunasa.idOperacion'];
        $this->sunasa->idPaisTitular = $request['sunasa.idPaisTitular'];
        $this->sunasa->idParentesco = $request['sunasa.idParentesco'];
        $this->sunasa->idRegimen = $request['sunasa.idRegimen'];
        $this->sunasa->idTipoDocumentoTitular = $request['sunasa.idTipoDocumentoTitular'];
        $this->sunasa->NroCarnetIdentidad = $request['sunasa.NroCarnetIdentidad'];
        $this->sunasa->NroDocumentoTitular = $request['sunasa.NroDocumentoTitular'];

        if( trim($request['sunasa.ProductoPlan1'])!="" && trim($request['sunasa.ProductoPlan2'])!="" ){
            $this->sunasa->ProductoYplan = substr("     ".$request['sunasa.ProductoPlan1'], -3) . $request['sunasa.ProductoPlan2'];
        }

        $this->sunasa->RUCempleador = $request['sunasa.RUCempleador'];

        if( trim($request['sunasa.NroAfiliacion1'])!="" && trim($request['sunasa.NroAfiliacion2'])!="" && trim($request['sunasa.NroAfiliacion3'])!="" ){
            $this->sunasa->SisNroAfiliacion = $request['sunasa.NroAfiliacion1'].'-'.$request['sunasa.NroAfiliacion2'].'-'.$request['sunasa.NroAfiliacion3'];
        }

        $this->sunasa->SisSepelioDni = $request['sunasa.SisSepelioDni'];
        $this->sunasa->SisSepelioFnacimiento = $request['sunasa.SisSepelioFnacimiento'];
        $this->sunasa->SisSepelioSexo = $request['sunasa.SisSepelioSexo'];
        $this->sunasa->ValidacionRegIdentidad = $request['sunasa.ValidacionRegIdentidad'];

        $this->sunasa->YaNoTieneSeguro = true;
        // .NuevoSeguro = chkNuevoSeguro.Value      'No se graba en la BD
        // If mi_Opcion = sghModificar Then
        //    If mb_YaNoTieneSeguroUltimoRegistroGrabado = False And chkNoTieneSeguro.Value = 1 Then
        //       .NuevoSeguro = True
        //    End If
        // End If
        $this->sunasa->save();
        // dd('sunasa', $this->sunasa);
        return $this->sunasa;
    }
}
