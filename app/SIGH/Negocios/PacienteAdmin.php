<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Autogenerado;
use App\SIGH\Models\Common\GeneradorNroHistoriaClinica;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\PacienteParentesco;
use App\SIGH\Models\Common\PacienteRepresentante;
use App\SIGH\Models\Common\PacienteVinculo;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Maestra\Sexo;

class PacienteAdmin extends Paciente {

    public $isNew = false;

    public $request;

    public function deleteData()
    {
        $d1 = $this->sunasa()->delete();
        $d2 = $this->historia()->delete();
        $d3 = $this->datosAdicionales()->delete();
        $d4 = $this->delete();
        Auditoria::AgregarV(auth()->id(), "E", $this->IdPaciente, "Pacientes", "0", deviceName(), "");
        // dd($d1, $d2, $d3, $d4);
        return false;
    }

    public function makeNroDocumento()
    {   
        $madre = ($this->getMadre($this->request['Vinculos'])); //add
        if( $this->request->IdDocIdentidad == 8 ){ //Madre: TipoDoc + DNI + N°Hjo
            /*$parts = [
                $this->request['madreTipoDocumento'],
                $this->request['madreDocumento'],
                $this->request['NroOrdenHijo'],
            ];*/
            $parts = [
                $madre['IdTipoDoc'],
                $madre['NroDocumento'],
                $this->request['NroOrdenHijo'],
            ];
            //dd(implode("", $parts));
            return implode("", $parts);
            
        }

        if( $this->request->IdDocIdentidad == 9 ){ //Madre: Autogenerado + N°Hjo
            /*$madreAutogenerado = Autogenerado::makeSimple(
                $this->request['madreApellidoPaterno'],
                $this->request['madreApellidoMaterno'],
                $this->request['madrePrimerNombre'],
                $this->request['madreSegundoNombre']?? ''
            );*/
            $nombres = explode(' ', $madre['Nombres'], 2);
            $madreAutogenerado = Autogenerado::makeSimple(
                $madre['ApellidoPaterno'],
                $madre['ApellidoMaterno'],
                $nombres[0],
                $nombres[1]?? ''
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
        $this->isNew = !$this->IdPaciente;
        // DATOS HISTORIA
        $this->IdDocIdentidad = $this->request['IdDocIdentidad'];
        $this->NroDocumento = $this->makeNroDocumento();
        $this->NroHistoriaClinica = $this->request['NroHistoriaClinica'];
        $this->IdTipoNumeracion = $this->request['IdTipoNumeracion'];

        // DATOS PACIENTE
        $this->ApellidoPaterno = $this->request['ApellidoPaterno'];
        $this->ApellidoMaterno = $this->request['ApellidoMaterno'];
        $this->PrimerNombre = $this->request['PrimerNombre'];
        $this->SegundoNombre = $this->request['SegundoNombre'];
        $this->TercerNombre = $this->request['TercerNombre'];
        $this->FechaNacimiento = $this->request['FechaNacimiento'];
        $this->IdTipoSexo = $this->request['IdTipoSexo'];
        $this->NroOrdenHijo = $this->request['NroOrdenHijo'];
        $this->IdEtnia = $this->request['IdEtnia'];
        $this->IdIdioma = $this->request['IdIdioma'];
        $this->Observacion = $this->request['Observacion'];
        $this->IdEstadoCivil = $this->request['IdEstadoCivil'];
        $this->IdGradoInstruccion = $this->request['IdGradoInstruccion'];
        $this->Telefono = $this->request['Telefono'];
        $this->TieneTelefono = $this->request['TieneTelefono'];
        $this->IdProcedencia = $this->request['IdProcedencia'];
        $this->IdTipoOcupacion = $this->request['IdTipoOcupacion'];
        $this->Email = $this->request['Email'];

        $this->GrupoSanguineo = $this->request['GrupoSanguineo'];
        $this->FactorRh = $this->request['FactorRh'];
        $this->Religion = $this->request['Religion'];

        // DATOS MADRE
        /*$this->madreTipoDocumento = $this->request['madreTipoDocumento'];
        $this->madreDocumento = $this->request['madreDocumento'];
        $this->madreApellidoPaterno = $this->request['madreApellidoPaterno'];
        $this->madreApellidoMaterno = $this->request['madreApellidoMaterno'];
        $this->madrePrimerNombre = $this->request['madrePrimerNombre'];
        $this->madreSegundoNombre = $this->request['madreSegundoNombre'];

        // DATOS PADRE (new)
        $this->padreTipoDocumento = $this->request['padreTipoDocumento'];
        $this->padreDocumento = $this->request['padreDocumento'];
        $this->padreApellidoPaterno = $this->request['padreApellidoPaterno'];
        $this->padreApellidoMaterno = $this->request['padreApellidoMaterno'];
        $this->padrePrimerNombre = $this->request['padrePrimerNombre'];
        $this->padreSegundoNombre = $this->request['padreSegundoNombre'];*/

        // DATOS UBIGEO
        $this->IdPaisDomicilio = $this->request['IdPaisDomicilio'];
        $this->IdDistritoDomicilio = $this->request['IdDistritoDomicilio'];
        $this->IdCentroPobladoDomicilio = $this->request['IdCentroPobladoDomicilio'];
        $this->DireccionDomicilio = $this->request['DireccionDomicilio'];

        $this->IdPaisProcedencia = $this->request['IdPaisProcedencia'];
        $this->IdDistritoProcedencia = $this->request['IdDistritoProcedencia'];
        $this->IdCentroPobladoProcedencia = $this->request['IdCentroPobladoProcedencia'];

        $this->IdPaisNacimiento = $this->request['IdPaisNacimiento'];
        $this->IdDistritoNacimiento = $this->request['IdDistritoNacimiento'];
        $this->IdCentroPobladoNacimiento = $this->request['IdCentroPobladoNacimiento'];
        $this->Autogenerado = $this->makeAutogenerado();

        $this->Firma = $this->request['Firma'];
        $this->Imagen = $this->request['Imagen'];

        $this->save();
        // dd('paciente', $this->toArray());
        
        // DATOS ADICIONALES
        $this->saveDatosAdicionales();
        
        // HISTORIA CLINICA
        if($this->isNew || !$this->historia) $this->saveHistoria();
        
        // SUNASA
        $this->saveSunasa();
        
        //representante legal
        $this->saveVinculos();

        Auditoria::AgregarV(auth()->id(), ($this->isNew? 'A': 'E'), $this->IdPaciente, "Pacientes", "0", deviceName(), "");      // 'ListBarItems.idListItem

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

    public function saveHistoria()
    {
        $this->historia->IdPaciente = $this->IdPaciente;
        $this->historia->IdTipoNumeracion  = $this->IdTipoNumeracion;
        if( $this->historia->IdTipoNumeracion !=  sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual){
            if( Parametro::select(287) == "S"){ //'Requerimiento INSNSB, Actualizado por FCV 30032015
                $this->historia->NroHistoriaClinica = $this->NroDocumento;
            }else{
                $this->historia->NroHistoriaClinica = GeneradorNroHistoriaClinica::generate($this->IdTipoNumeracion);
            }
        }

        if( $this->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada){
            throw new \Exception("La opcion de Historias Recicladas aun no esta implementada", 501);
        }

        $this->historia->FechaCreacion = $this->request->FechaCreacion?? now();
        $this->historia->FechaPasoAPasivo = 0;
        $this->historia->IdEstadoHistoria = 1;
        $this->historia->idTipoHistoria = 1;

        if( in_array($this->historia->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada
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

    public function saveSunasa()
    {
        $this->sunasa->AnteriorIdTipoDocumentoAsegurado = $this->request['sunasa.DocumentoAnterior'];
        $this->sunasa->AnteriorNroDocumentoAsegurado = $this->request['sunasa.NroDocumentoAnterior'];
        $this->sunasa->ApellidoCasada = $this->request['sunasa.ApellidoCasada'];
        $this->sunasa->CodigoEstablecimientoIAFA = $this->request['sunasa.CodigoEstablecimientoIAFA'];
        $this->sunasa->CodigoEstablecimientoRENAES = $this->request['sunasa.CodigoEstablecimientoRENAES'];
        $this->sunasa->CodigoIAFA = $this->request['sunasa.CodigoIAFA'];
        $this->sunasa->DNIusarioOperacion = $this->request['sunasa.DNIusarioOperacion'];
        $this->sunasa->EstadoDelSeguro = $this->request['sunasa.EstadoDelSeguro'];
        $this->sunasa->FechaEnvio = $this->request['sunasa.FechaEnvio'];
        $this->sunasa->FechaFinalAfiliacion = $this->request['sunasa.FechaFinalAfiliacion'];
        $this->sunasa->FechaInicioAfiliacion = $this->request['sunasa.FechaInicioAfiliacion'];
        $this->sunasa->IdAfiliacion = $this->request['sunasa.IdAfiliacion'];
        $this->sunasa->idOperacion = $this->request['sunasa.idOperacion'];
        $this->sunasa->idPaisTitular = $this->request['sunasa.idPaisTitular'];
        $this->sunasa->idParentesco = $this->request['sunasa.idParentesco'];
        $this->sunasa->idRegimen = $this->request['sunasa.idRegimen'];
        $this->sunasa->idTipoDocumentoTitular = $this->request['sunasa.idTipoDocumentoTitular'];
        $this->sunasa->NroCarnetIdentidad = $this->request['sunasa.NroCarnetIdentidad'];
        $this->sunasa->NroDocumentoTitular = $this->request['sunasa.NroDocumentoTitular'];

        if( trim($this->request['sunasa.ProductoPlan1'])!="" && trim($this->request['sunasa.ProductoPlan2'])!="" ){
            $this->sunasa->ProductoYplan = substr("     ".$this->request['sunasa.ProductoPlan1'], -3) . $this->request['sunasa.ProductoPlan2'];
        }

        $this->sunasa->RUCempleador = $this->request['sunasa.RUCempleador'];

        if( trim($this->request['sunasa.NroAfiliacion1'])!="" && trim($this->request['sunasa.NroAfiliacion2'])!="" && trim($this->request['sunasa.NroAfiliacion3'])!="" ){
            $this->sunasa->SisNroAfiliacion = $this->request['sunasa.NroAfiliacion1'].'-'.$this->request['sunasa.NroAfiliacion2'].'-'.$this->request['sunasa.NroAfiliacion3'];
        }

        $this->sunasa->SisSepelioDni = $this->request['sunasa.SisSepelioDni'];
        $this->sunasa->SisSepelioFnacimiento = $this->request['sunasa.SisSepelioFnacimiento'];
        $this->sunasa->SisSepelioSexo = $this->request['sunasa.SisSepelioSexo'];
        $this->sunasa->ValidacionRegIdentidad = $this->request['sunasa.ValidacionRegIdentidad'];

        $this->sunasa->YaNoTieneSeguro = true;
        // .NuevoSeguro = chkNuevoSeguro.Value      'No se graba en la BD
        // If mi_Opcion = sghModificar Then
        //    If mb_YaNoTieneSeguroUltimoRegistroGrabado = False And chkNoTieneSeguro.Value = 1 Then
        //       .NuevoSeguro = True
        //    End If
        // End If
        $this->sunasa->save();
        // dd('sunasa', $this->sunasa);
        $this->saveInNovarad();
        return $this->sunasa;
    }

    public function saveInNovarad(){
        $sync = Parametro::findKey('Novarad.SINCRONIZAR') == 1;
        if( !$sync ) return false;
        $event = $this->isNew ? \Modules\HL7\Models\ADT::EVENT_REGISTER : \Modules\HL7\Models\ADT::EVENT_UPDATE;
        $hl7 = \Modules\HL7\Models\ADT::build($this->IdPaciente, null, $event);
        return $hl7->send();
    }

    public function saveVinculos(){
        if(count($this->request['Vinculos'])){
            $data = collect($this->request['Vinculos']);
            foreach ($data as $vinculo) {
                if(isset($vinculo['Action'])){
                    if ($vinculo['Action'] == 'delete') PacienteVinculo::find($vinculo['IdPacienteVinculo'])->delete();

                    if ($vinculo['Action'] == 'edit' || $vinculo['Action'] == 'create') {
                        $activo = $vinculo['Activo'] ?? false;
                        if($activo){
                            PacienteVinculo::where('IdPaciente',$this->IdPaciente)
                                                ->where('IdVinculoRol',$vinculo['IdVinculoRol'])
                                                ->update(['Activo' => false]);
                        }
                        if($vinculo['Action'] == 'edit'){
                            $pacienteVinculo = PacienteVinculo::find($vinculo['IdPacienteVinculo']);
                            $pacienteVinculo->saveData($this->getObjetPcienteVinculo($vinculo));
                        }else if($vinculo['Action'] == 'create'){
                            $pacienteVinculo = new PacienteVinculo();
                            $pacienteVinculo->saveData($this->getObjetPcienteVinculo($vinculo));
                        }
                    }
                }
                
            }
            
        }
    }

    public function getObjetPcienteVinculo($vinculo)
    {
        return (Object) [
            'IdPaciente' => $this->IdPaciente,
            'IdVinculoRol' => $vinculo['IdVinculoRol'],
            'IdParentesco' => $vinculo['IdParentesco'],
            'IdTipoDoc' => $vinculo['IdTipoDoc'],
            'NroDocumento' => $vinculo['NroDocumento'],
            'ApellidoPaterno' => $vinculo['ApellidoPaterno'],
            'ApellidoMaterno' => $vinculo['ApellidoMaterno'],
            'Nombres' => $vinculo['Nombres'],
            'Telefono' => $vinculo['Telefono'],
            'Email' => $vinculo['Email'],
            'IdDistrito' => $vinculo['IdDistrito'],
            'Direccion' => $vinculo['Direccion'],
            'Activo' => $vinculo['Activo'] ?? false,
        ];
    }

    public function getMadre($data){
        return collect($data)->first(function($vinculo){
            return $vinculo['IdParentesco'] == PacienteParentesco::ID_MADRE;
        });

    }
}
