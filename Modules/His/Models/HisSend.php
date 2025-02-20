<?php

namespace Modules\His\Models;

use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\His\Http\Resources\HisResource;

class HisSend extends HisAtencion
{   
    public $codigoEstablecimiento = null;

    public function __construct(){

        $this->codigoEstablecimiento = (String) param('DATOS_GENERALES.CODIGO_ESTABL_HIS'); //"99990001";
    }

    public function sendHis(){
        //$this->codigoEstablecimiento = (String) ltrim(Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'))->Codigo, '0');
         //(String) param('DATOS_GENERALES.CODIGO_ESTABL_HIS');
        $trama = $this->trama();

        return $trama;
    }

    public function trama(){
        $data =  [
            'idEntidad' => $this->codigoEstablecimiento, //código de Ipress
            'fecEnvio'  => now()->format('Ymd'),// "20250119",
            'tipoEnvio' => "1",
            'accion'    => "1",
            'registro'  => [$this->registro()],
        ];

        return $data;

    }

    public function tramaDelete(){
        $trama = [
            'fecEnvio' => now()->format('Ymd'),
            'idEntidad' => $this->codigoEstablecimiento,
            'registro' => [
                [
                    'idCita' => $this->IdCitaMinsa,
                    'idExterno' => (string) $this->Fgdiag,
                    'idSecuencial' => "1"
                ]
                
            ],
            'tipoEnvio' => "1"
        ];

        return $trama;
    }

    public function registro(){
        return [
            'idSecuencial'  => "1",
            'idExterno'     => (string) $this->Fgdiag,
            'idCita'        => $this->IdCitaMinsa,
            'paciente'      => $this->paciente(),
            'personalRegistra'  => $this->personalRegistra(),
            'personalAtiende'   => $this->personalAtiende(),
            'cita'          => $this->cita(),

        ];
    }

    public function cita(){
        
        return[
            'fecAtencion' => (string) $this->FechaIngreso->format('Ymd'),
            'idUPS' => (string) "303101", //FALTA
            "codRenipress" => "4210", // BUSCAR ESTE DATO
            'idTurno' => (string) $this->Turno->Codigo,
            'idFinanciador' => (string )$this->IdFinanciamiento,
            'idTipCondEstab' => (string) $this->TipoCondicionALEstab->abrev, // NO OBLIGATORIO
            'idTipCondServ' => (string) $this->TipoCondicionAlServicio->abrev, // NO OBLIGATORIO
            'numeroAfiliacion' => (string) $this->NumeroAfiliacion,
            'fechaUltimaRegla' => (string) optional($this->FechaUltimaRegla)->format('Ymd'), // NO OBLIGATORIO
            //'idCondicionGestante' => NULL, // NO OBLIGATORIO
            //'idCentroPoblado' => NULL, // NO OBLIGATORIO
            //'codModularInstEducativa' => NULL, // NO OBLIGATORIO


            /*'edadregistro' => (string) $this->Edad, // opcional
            
            
            'componente' => (string) $this->Component,
            'idestablecimiento' => $this->codigoEstablecimiento,
            
            'annioedad' => (string) $this->getEdadPorTipo(Edad::YEARS),
            'mesedad' => (string) $this->getEdadPorTipo(Edad::MONTHS),
            'diaedad' => (string) $this->getEdadPorTipo(Edad::DAYS),
            'idtipedadregistro' => (string) $this->TipoEdad->Codigo,
            
            
            'estadoregistro' => (string) $this->EstadoRegistro,*/
            'examenFisico' => [
                "peso" => (string) $this->Peso,
                "talla" => (string) $this->Talla,
                "hemoglobina" => (string) $this->Hb,
                "perimetroCefalico" => (string) $this->Pc,
                "perimetroAbdominal" => (string) $this->Pab,
                //"pesoPregestacional" => "60.5"
            ],
            'items' => $this->itemCita(),
            


        ];
    }

    public function paciente(){

        return [
            'idTipoDoc' => (string) $this->IdTipoDoc,
            'numeroDoc' => (string) $this->NroDocumento,
            'apePaterno' => (string) $this->ApellidoPaterno,
            'apeMaterno' => (string) $this->ApellidoMaterno,
            'nombres'   => (string) $this->Nombres,
            'fecNacimiento' => (string) $this->FechaNacimiento->format('Ymd'),
            'idGenero'    => (string) $this->Sexo->CodigoHis,
            'idPais'    => (string) $this->Pais->Codigo,
            //'idestablecimiento' => (string) $this->codigoEstablecimiento,
            'idEtnia' => (string) $this->IdEtnia,
            'numHistoria' => (string) $this->NroArchivo,
            //'idflag' => (string)$this->IdFlag,


        ];
    }

    public function personalRegistra(){

        return [
            'idTipoDoc' => (string) $this->PersonalAtiendeRegistra->IdTipoDocumentoReg,
            'numeroDoc' => (string) $this->PersonalAtiendeRegistra->NroDocumentoReg,
            'apePaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->ApellidoPaterno,
            'apeMaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->ApellidoMaterno, // OPCIONAL
            'nombres' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->Nombres,
            'fecNacimiento' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->FechaNacimiento->format('Ymd'),
            'idGenero' => (string) $this->PersonalAtiendeRegistra->EmpleadoRegistra->TipoSexo->CodigoHis,
            'idPais' => (string) $this->PersonalAtiendeRegistra->PaisReg->Codigo,
            //'idestablecimiento' => $this->codigoEstablecimiento,
            'idProfesion' => (string) str_pad($this->PersonalAtiendeRegistra->IdProfesionReg, 2, '0', STR_PAD_LEFT),
            'idCondicion' => (string) $this->PersonalAtiendeRegistra->IdCondicionReg, 
            
        ];
        
    }

    public function personalAtiende(){

        return [
            'idTipoDoc' => (string) $this->PersonalAtiendeRegistra->IdTipoDocumentoAt,
            'numeroDoc' => (string) $this->PersonalAtiendeRegistra->NroDocumentoAt,
            'apePaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->ApellidoPaterno,
            'apeMaterno' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->ApellidoMaterno, // OPCIONAL
            'nombres' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->Nombres,
            'fecNacimiento' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->FechaNacimiento->format('Ymd'),
            'idGenero' => (string) $this->PersonalAtiendeRegistra->EmpleadoAtiende->TipoSexo->CodigoHis,
            'idPais' => (string) $this->PersonalAtiendeRegistra->PaisAt->Codigo,
            //'idestablecimiento' => $this->codigoEstablecimiento,
            'idProfesion' => (string) str_pad($this->PersonalAtiendeRegistra->IdProfesionAt, 2, '0', STR_PAD_LEFT),
            'idCondicion' => (string) $this->PersonalAtiendeRegistra->IdCondicionAt,
            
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
                "tipoDiagnostico" => $dx->TipoDx,
                "tipoItem" => $dx->TipoItem,
                "codigoItem" => $dx->Codigo,
                "labs" => $labs,  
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
                "tipoDiagnostico" => $cp->TipoDx,
                "tipoItem" => $cp->TipoItem,
                "codigoItem" => $cp->Codigo,
                "labs" => $labs,
            ];
        });

        return array_merge($dx->toArray(),$cp->toArray());
    }

    public function saveResponse($response, $trama, $action){

        if($response['codigo'] == '0000' && $response['mensaje'] == '' ){

            HisRespuesta::create([
                'IdHis' => $this->Id,
                'Trama' => json_encode($trama),
                'Respuesta' => json_encode($response),
                'Accion' => $action,
                'IdEmpleado' => userId(),
                'Fecha' => now(),
            ]);

            if($action == HisRespuesta::ELIMINADO){
                $this->IdCitaMinsa = null;
                $this->IdEstado = HisEstado::CERRADO;
            }else{
                $this->IdCitaMinsa = $response['idCita'];
                $this->IdEstado = HisEstado::ENVIADO;
            }
            $this->save();
            $response['His'] = new HisResource($this);
        }
        
        return $response;
    }

}
