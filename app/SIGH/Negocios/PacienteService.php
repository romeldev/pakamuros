<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Autogenerado;
use App\SIGH\Models\Common\GeneradorNroHistoriaClinica;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Parametro;

class PacienteService {

    protected $paciente;
    protected $request;
    protected $isNew = false;

    public function __construct(?Paciente $paciente)
    {
        $this->paciente = $paciente ?: new Paciente();
    }

    public function deleteData()
    {
        $d1 = $this->paciente->sunasa()->delete();
        $d2 = $this->paciente->historia()->delete();
        $d3 = $this->paciente->datosAdicionales()->delete();
        $d4 = $this->paciente->delete();
        Auditoria::AgregarV(auth()->id(), "E", $this->paciente->IdPaciente, "Pacientes", "0", deviceName(), "");
        // dd($d1, $d2, $d3, $d4);
        return false;
    }

    public function makeNroDocumento()
    {
        if( $this->request->IdDocIdentidad == 8 ){ //Madre: TipoDoc + DNI + N°Hjo
            $parts = [
                $this->request['madreTipoDocumento'],
                $this->request['madreDocumento'],
                $this->request['NroOrdenHijo'],
            ];
            return implode("", $parts);
        }

        if( $this->request->IdDocIdentidad == 9 ){ //Madre: Autogenerado + N°Hjo
            $madreAutogenerado = Autogenerado::makeSimple(
                $this->request['madreApellidoPaterno'],
                $this->request['madreApellidoMaterno'],
                $this->request['madrePrimerNombre'],
                $this->request['madreSegundoNombre']?? ''
            );

            $parts = [
                $madreAutogenerado,
                $this->request['NroOrdenHijo'],
            ];
            return implode("", $parts);
        }


        return $this->request['NroDocumento'];
    }

    public function saveData($request)
    {
        $this->request = $request;
        $this->isNew = !$this->paciente->IdPaciente;
        // dd('isNew', $this->isNew);
        // DATOS HISTORIA
        $this->paciente->IdDocIdentidad = $this->request['IdDocIdentidad'];
        $this->paciente->NroDocumento = $this->makeNroDocumento();
        $this->paciente->NroHistoriaClinica = $this->request['NroHistoriaClinica'];
        $this->paciente->IdTipoNumeracion = $this->request['IdTipoNumeracion'];

        // DATOS PACIENTE
        $this->paciente->ApellidoPaterno = $this->request['ApellidoPaterno'];
        $this->paciente->ApellidoMaterno = $this->request['ApellidoMaterno'];
        $this->paciente->PrimerNombre = $this->request['PrimerNombre'];
        $this->paciente->SegundoNombre = $this->request['SegundoNombre'];
        $this->paciente->TercerNombre = $this->request['TercerNombre'];
        $this->paciente->FechaNacimiento = $this->request['FechaNacimiento'];
        $this->paciente->IdTipoSexo = $this->request['IdTipoSexo'];
        $this->paciente->NroOrdenHijo = $this->request['NroOrdenHijo'];
        $this->paciente->IdEtnia = $this->request['IdEtnia'];
        $this->paciente->IdIdioma = $this->request['IdIdioma'];
        $this->paciente->Observacion = $this->request['Observacion'];
        $this->paciente->IdEstadoCivil = $this->request['IdEstadoCivil'];
        $this->paciente->IdGradoInstruccion = $this->request['IdGradoInstruccion'];
        $this->paciente->Telefono = $this->request['Telefono'];
        $this->paciente->IdProcedencia = $this->request['IdProcedencia'];
        $this->paciente->IdTipoOcupacion = $this->request['IdTipoOcupacion'];
        $this->paciente->Email = $this->request['Email'];

        $this->paciente->GrupoSanguineo = $this->request['GrupoSanguineo'];
        $this->paciente->FactorRh = $this->request['FactorRh'];
        $this->paciente->Religion = $this->request['Religion'];

        // DATOS MADRE
        $this->paciente->madreTipoDocumento = $this->request['madreTipoDocumento'];
        $this->paciente->madreDocumento = $this->request['madreDocumento'];
        $this->paciente->madreApellidoPaterno = $this->request['madreApellidoPaterno'];
        $this->paciente->madreApellidoMaterno = $this->request['madreApellidoMaterno'];
        $this->paciente->madrePrimerNombre = $this->request['madrePrimerNombre'];
        $this->paciente->madreSegundoNombre = $this->request['madreSegundoNombre'];

        // DATOS PADRE (new)
        $this->paciente->padreTipoDocumento = $this->request['padreTipoDocumento'];
        $this->paciente->padreDocumento = $this->request['padreDocumento'];
        $this->paciente->padreApellidoPaterno = $this->request['padreApellidoPaterno'];
        $this->paciente->padreApellidoMaterno = $this->request['padreApellidoMaterno'];
        $this->paciente->padrePrimerNombre = $this->request['padrePrimerNombre'];
        $this->paciente->padreSegundoNombre = $this->request['padreSegundoNombre'];

        // DATOS UBIGEO
        $this->paciente->IdPaisDomicilio = $this->request['IdPaisDomicilio'];
        $this->paciente->IdDistritoDomicilio = $this->request['IdDistritoDomicilio'];
        $this->paciente->IdCentroPobladoDomicilio = $this->request['IdCentroPobladoDomicilio'];
        $this->paciente->DireccionDomicilio = $this->request['DireccionDomicilio'];

        $this->paciente->IdPaisProcedencia = $this->request['IdPaisProcedencia'];
        $this->paciente->IdDistritoProcedencia = $this->request['IdDistritoProcedencia'];
        $this->paciente->IdCentroPobladoProcedencia = $this->request['IdCentroPobladoProcedencia'];

        $this->paciente->IdPaisNacimiento = $this->request['IdPaisNacimiento'];
        $this->paciente->IdDistritoNacimiento = $this->request['IdDistritoNacimiento'];
        $this->paciente->IdCentroPobladoNacimiento = $this->request['IdCentroPobladoNacimiento'];
        $this->paciente->Autogenerado = $this->paciente->makeAutogenerado();

        $this->paciente->Firma = $this->request['Firma'];
        $this->paciente->Imagen = $this->request['Imagen'];

        $this->paciente->save();
        // dd('paciente', $this->paciente->toArray());

        // DATOS ADICIONALES
        $this->saveDatosAdicionales();

        // HISTORIA CLINICA
        if($this->isNew || !$this->paciente->historia) $this->saveHistoria();

        // SUNASA
        $this->saveSunasa();
        // dd('atencion success', $this->paciente->toArray());

        Auditoria::AgregarV(auth()->id(), ($this->isNew? 'A': 'E'), $this->paciente->IdPaciente, "Pacientes", "0", deviceName(), "");      // 'ListBarItems.idListItem

        $this->paciente->SegundoNombre = $this->paciente->SegundoNombre.'1';
        $this->paciente->save();
        $this->paciente->SegundoNombre = $this->paciente->SegundoNombre.'2';
        $this->paciente->save();
        $this->paciente->SegundoNombre = $this->paciente->SegundoNombre.'3';
        $this->paciente->save();

        return $this->paciente;
    }

    public function saveDatosAdicionales()
    {
        $this->paciente->datosAdicionales->FNacimientoCalculada = 0;
        $this->paciente->datosAdicionales->save();
        // dd('datosAdicionales', $this->paciente->datosAdicionales->toArray());
        return $this->paciente->datosAdicionales;
    }

    public function saveHistoria()
    {
        $this->paciente->historia->IdPaciente = $this->paciente->IdPaciente;
        $this->paciente->historia->IdTipoNumeracion  = $this->paciente->IdTipoNumeracion;
        if( $this->paciente->historia->IdTipoNumeracion !=  sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual){
            if( Parametro::select(287) == "S"){ //'Requerimiento INSNSB, Actualizado por FCV 30032015
                $this->paciente->historia->NroHistoriaClinica = $this->paciente->NroDocumento;
            }else{
                $this->paciente->historia->NroHistoriaClinica = GeneradorNroHistoriaClinica::generate($this->paciente->IdTipoNumeracion);
            }
        }

        if( $this->paciente->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada){
            throw new \Exception("La opcion de Historias Recicladas aun no esta implementada", 501);
        }

        $this->paciente->historia->FechaCreacion = $this->request->FechaCreacion?? now();
        $this->paciente->historia->FechaPasoAPasivo = 0;
        $this->paciente->historia->IdEstadoHistoria = 1;
        $this->paciente->historia->idTipoHistoria = 1;

        if( in_array($this->paciente->historia->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada
        ])){
            $this->paciente->historia->save();
            // dd('historia', $historia->toArray());
        }else {
            throw new Exception("No se guarda historia para el tipo de numeracion", 500);
        }

        // Actualiza NroHistoria en el paciente
        $this->paciente->NroHistoriaClinica = $this->paciente->historia->NroHistoriaClinica;
        $this->paciente->save();
        // dd('historia', $this->paciente->historia->toArray());
        return $this->paciente->historia;
    }

    public function saveSunasa()
    {
        $this->paciente->sunasa->AnteriorIdTipoDocumentoAsegurado = $this->request['sunasa.DocumentoAnterior'];
        $this->paciente->sunasa->AnteriorNroDocumentoAsegurado = $this->request['sunasa.NroDocumentoAnterior'];
        $this->paciente->sunasa->ApellidoCasada = $this->request['sunasa.ApellidoCasada'];
        $this->paciente->sunasa->CodigoEstablecimientoIAFA = $this->request['sunasa.CodigoEstablecimientoIAFA'];
        $this->paciente->sunasa->CodigoEstablecimientoRENAES = $this->request['sunasa.CodigoEstablecimientoRENAES'];
        $this->paciente->sunasa->CodigoIAFA = $this->request['sunasa.CodigoIAFA'];
        $this->paciente->sunasa->DNIusarioOperacion = $this->request['sunasa.DNIusarioOperacion'];
        $this->paciente->sunasa->EstadoDelSeguro = $this->request['sunasa.EstadoDelSeguro'];
        $this->paciente->sunasa->FechaEnvio = $this->request['sunasa.FechaEnvio'];
        $this->paciente->sunasa->FechaFinalAfiliacion = $this->request['sunasa.FechaFinalAfiliacion'];
        $this->paciente->sunasa->FechaInicioAfiliacion = $this->request['sunasa.FechaInicioAfiliacion'];
        $this->paciente->sunasa->IdAfiliacion = $this->request['sunasa.IdAfiliacion'];
        $this->paciente->sunasa->idOperacion = $this->request['sunasa.idOperacion'];
        $this->paciente->sunasa->idPaisTitular = $this->request['sunasa.idPaisTitular'];
        $this->paciente->sunasa->idParentesco = $this->request['sunasa.idParentesco'];
        $this->paciente->sunasa->idRegimen = $this->request['sunasa.idRegimen'];
        $this->paciente->sunasa->idTipoDocumentoTitular = $this->request['sunasa.idTipoDocumentoTitular'];
        $this->paciente->sunasa->NroCarnetIdentidad = $this->request['sunasa.NroCarnetIdentidad'];
        $this->paciente->sunasa->NroDocumentoTitular = $this->request['sunasa.NroDocumentoTitular'];

        if( trim($this->request['sunasa.ProductoPlan1'])!="" && trim($this->request['sunasa.ProductoPlan2'])!="" ){
            $this->paciente->sunasa->ProductoYplan = substr("     ".$this->request['sunasa.ProductoPlan1'], -3) . $this->request['sunasa.ProductoPlan2'];
        }

        $this->paciente->sunasa->RUCempleador = $this->request['sunasa.RUCempleador'];

        if( trim($this->request['sunasa.NroAfiliacion1'])!="" && trim($this->request['sunasa.NroAfiliacion2'])!="" && trim($this->request['sunasa.NroAfiliacion3'])!="" ){
            $this->paciente->sunasa->SisNroAfiliacion = $this->request['sunasa.NroAfiliacion1'].'-'.$this->request['sunasa.NroAfiliacion2'].'-'.$this->request['sunasa.NroAfiliacion3'];
        }

        $this->paciente->sunasa->SisSepelioDni = $this->request['sunasa.SisSepelioDni'];
        $this->paciente->sunasa->SisSepelioFnacimiento = $this->request['sunasa.SisSepelioFnacimiento'];
        $this->paciente->sunasa->SisSepelioSexo = $this->request['sunasa.SisSepelioSexo'];
        $this->paciente->sunasa->ValidacionRegIdentidad = $this->request['sunasa.ValidacionRegIdentidad'];

        $this->paciente->sunasa->YaNoTieneSeguro = true;
        // .NuevoSeguro = chkNuevoSeguro.Value      'No se graba en la BD
        // If mi_Opcion = sghModificar Then
        //    If mb_YaNoTieneSeguroUltimoRegistroGrabado = False And chkNoTieneSeguro.Value = 1 Then
        //       .NuevoSeguro = True
        //    End If
        // End If
        $this->paciente->sunasa->save();
        // dd('sunasa', $this->paciente->sunasa->toArray());
        $this->saveInNovarad();
        return $this->paciente->sunasa;
    }

    public function saveInNovarad(){
        $sync = Parametro::findKey('Novarad.SINCRONIZAR') == 1;
        if( !$sync ) return false;
        $event = $this->isNew ? \Modules\HL7\Models\ADT::EVENT_REGISTER : \Modules\HL7\Models\ADT::EVENT_UPDATE;
        $hl7 = \Modules\HL7\Models\ADT::build($this->paciente->IdPaciente, null, $event);
        return $hl7->send();
    }
}
