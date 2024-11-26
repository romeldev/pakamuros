<?php

namespace Modules\His\Models;

use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\His\Http\Resources\HisResource;

class HisSend extends HisAtencion
{   
    public $codigoEstablecimiento = null;

    public function sendHis(){
        $this->codigoEstablecimiento = (String) ltrim(Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'))->Codigo, '0');
        $trama = $this->trama();

        return $trama;
    }

    public function trama(){
        $data =  [
            'cita' => $this->cita(),
            'personal_registra' => $this->personalRegistra(),
            'personal_atiende' => $this->personalAtiende(),
            'paciente' => $this->paciente()
        ];

        return $data;

    }

    public function cita(){
        
        return[
            'edadregistro' => (string) $this->Edad, // opcional
            'idfinanciador' => (string )$this->IdFinanciamiento,
            'idturno' => (string) $this->Turno->Codigo,
            'componente' => (string) $this->Component,
            'idestablecimiento' => $this->codigoEstablecimiento,
            'numeroafiliacion' => (string) $this->NumeroAfiliacion, // opcional
            'annioedad' => (string) $this->getEdadPorTipo(Edad::YEARS),
            'mesedad' => (string) $this->getEdadPorTipo(Edad::MONTHS),
            'diaedad' => (string) $this->getEdadPorTipo(Edad::DAYS),
            'idtipedadregistro' => (string) $this->TipoEdad->Codigo,
            'fechaatencion' => (string) $this->FechaIngreso->format('Ymd'),
            'idups' => (string) "303101", //FALTA
            'estadoregistro' => (string) $this->EstadoRegistro,
            'fgdiag' => (string) $this->Fgdiag,
            'fechaultimaregla' => (string) optional($this->FechaUltimaRegla)->format('Ymd'), // NO OBLIGATORIO
            //'idcondiciongestante' => (int) $this->IdCondicionGestante, // NO OBLIGATORIO
            'idtipcondestab' => (string) $this->TipoCondicionALEstab->abrev, // NO OBLIGATORIOñ
            'idtipcondserv' => (string) $this->TipoCondicionAlServicio->abrev, // NO OBLIGATORIO
            'items' => $this->itemCita(),
            'examenfisico' => [
                "peso" => (string) $this->Peso,
                "talla" => (string) $this->Talla,
                "hemoglobina" => (string) $this->Hb,
                "perimetrocefalico" => (string) $this->Pc,
                "perimetroabdominal" => (string) $this->Pab,
                //"pesopregestacional" => "60.5"
            ]


        ];
    }

    public function paciente(){

        return [
            'idtipodoc' => (string) $this->IdTipoDoc, // revisar
            'nrodocumento' => (string) $this->NroDocumento,
            'apepaterno' => (string) $this->ApellidoPaterno,
            'apematerno' => (string) $this->ApellidoMaterno,
            'nombres'   => (string) $this->Nombres,
            'fechanacimiento' => (string) $this->FechaNacimiento->format('Ymd'),
            'idsexo'    => (string) $this->Sexo->CodigoHis,
            'idpais'    => (string) $this->Pais->Codigo,
            'idestablecimiento' => (string) $this->codigoEstablecimiento,
            'idetnia' => (string) $this->Etnia->IdEtniaSis,
            'nrohistoriaclinica' => (string) $this->NroArchivo,
            'idflag' => (string)$this->IdFlag,


        ];
    }

    public function personalRegistra(){

        return [
            'idtipodoc' => (string) $this->PersonalAtiendeRegistra->IdTipoDocumentoReg, // revisar
            'nrodocumento' => (string) $this->PersonalAtiendeRegistra->NroDocumentoReg,
            'apepaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->ApellidoPaterno,
            'apematerno' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->ApellidoMaterno, // OPCIONAL
            'nombres' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->Nombres,
            'fechanacimiento' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->FechaNacimiento->format('Ymd'),
            'idsexo' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->TipoSexo->CodigoHis,
            'idpais' => (string) $this->PersonalAtiendeRegistra->PaisReg->Codigo,
            //'idestablecimiento' => $this->codigoEstablecimiento,
            'idcondicion' => (string) $this->PersonalAtiendeRegistra->CondicionReg->IdCondicionHis,
            'idprofesion' => (string) $this->PersonalAtiendeRegistra->TipoEmpleadoReg->TipoEmpleadoHIS,
        ];
        
    }

    public function personalAtiende(){

        return [
            'idtipodoc' => (string) $this->PersonalAtiendeRegistra->IdTipoDocumentoAt, // revisar
            'nrodocumento' => (string) $this->PersonalAtiendeRegistra->NroDocumentoAt,
            'apepaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->ApellidoPaterno,
            'apematerno' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->ApellidoMaterno, // OPCIONAL
            'nombres' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->Nombres,
            'fechanacimiento' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->FechaNacimiento->format('Ymd'),
            'idsexo' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->TipoSexo->CodigoHis,
            'idpais' => (string) $this->PersonalAtiendeRegistra->PaisAt->Codigo,
            //'idestablecimiento' => $this->codigoEstablecimiento,
            'idcondicion' => (string) $this->PersonalAtiendeRegistra->CondicionAt->IdCondicionHis,
            'idprofesion' => (string) $this->PersonalAtiendeRegistra->TipoEmpleadoAt->TipoEmpleadoHIS,
        ];
        
    }

    public function itemCita(){
        $dx =  $this->Diagnosticos->map(function($dx){
            $labs = [];
            if($dx->IdHisLab){
                array_push($labs, [
                    "codigo" => (string) $dx->HisLab->Codigo,
                    "valor"  => $dx->HisLab->Valor
                ]) ;
            }
            if($dx->IdHisLab2){
                array_push($labs, [
                    "codigo" => (string) $dx->HisLab2->Codigo,
                    "valor"  => $dx->HisLab2->Valor
                ]) ;
            }
            if($dx->IdHisLab3){
                array_push($labs, [
                    "codigo" => (string) $dx->HisLab3->Codigo,
                    "valor"  => $dx->HisLab3->Valor
                ]) ;
            }
            return [
                "labs" => $labs,
                "tipodiagnostico" => $dx->TipoDx,
                "codigo" => $dx->Codigo,
                "tipoitem" => $dx->TipoItem,
            ];
        });

        $cp =  $this->Procedimientos->map(function($cp){
            $labs = [];
            if($cp->IdHisLab){
                array_push($labs, [
                    "codigo" => (string) $cp->HisLab->Codigo,
                    "valor"  => $cp->HisLab->Valor
                ]) ;
            }
            if($cp->IdHisLab2){
                array_push($labs, [
                    "codigo" => (string) $cp->HisLab2->Codigo,
                    "valor"  => $cp->HisLab2->Valor
                ]) ;
            }
            if($cp->IdHisLab3){
                array_push($labs, [
                    "codigo" => (string)$cp->HisLab3->Codigo,
                    "valor"  => $cp->HisLab3->Valor
                ]) ;
            }
            return [
                "labs" => $labs,
                "tipodiagnostico" => $cp->TipoDx,
                "codigo" => $cp->Codigo,
                "tipoitem" => $cp->TipoItem,
            ];
        });

        return array_merge($dx->toArray(),$cp->toArray());
    }

    public function saveResponse($response, $trama){
        $this->Respuesta->Id = $this->Id;
        $this->Respuesta->Trama = json_encode($trama);
        $this->Respuesta->Respuesta = json_encode($response);
        $this->Respuesta->save();

        if($response['estado'] == 'OK'){
            $this->IdCitaMinsa = $response['idCita'];
            $this->IdEstado = HisEstado::ENVIADO;
            $this->save();
            $response['His'] = new HisResource($this);
        }
        
        return $response;
    }

}
