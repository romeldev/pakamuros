<?php

namespace Modules\His\Models;

use Modules\Common\Models\Empleado;
use Modules\His\Http\Resources\HisResource;

class HisSend extends HisAtencion
{   
    public $codigoEstablecimiento = null;

    public function __construct(){

        $this->codigoEstablecimiento = (String) param('DATOS_GENERALES.CODIGO_ESTABL_HIS'); //*/"99990001";
    }

    public function trama($view = false){
        $data =  [
            'idEntidad' => $this->codigoEstablecimiento, //código de Ipress
            'fecEnvio'  => now()->format('Ymd'),
            'tipoEnvio' => "1",
            'accion'    => $this->Accion == "2" ? "2" :  "1",
            'registro'  => [$this->registro($view)],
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

    public function registro($view){
        return [
            'idSecuencial'  => "1",
            'idExterno'     => (string) $this->Fgdiag,
            'idCita'        => $this->IdCitaMinsa,
            'paciente'      => $this->paciente(),
            'personalRegistra'  => $view ? $this->personalRegistraViewTrama() : $this->personalRegistra(),
            'personalAtiende'   => $this->personalAtiende(),
            'cita'          => $this->cita(),

        ];
    }

    public function cita(){
        
        $data = [
            'fecAtencion' => (string) $this->FechaIngreso->format('Ymd'),
            'idUPS' => (string) optional($this->Servicio->Especialidad->UpsHis)->Codigo,
            "codRenipress" => param('DATOS_GENERALES.COD_RENIPRESS'),
            'idTurno' => (string) $this->Turno->Codigo,
            'idFinanciador' => (string )$this->IdFinanciamiento,
            'idTipCondEstab' => (string) $this->TipoCondicionALEstab->abrev, // NO OBLIGATORIO
            'idTipCondServ' => (string) $this->TipoCondicionAlServicio->abrev, // NO OBLIGATORIO
            'numeroAfiliacion' => (string) $this->NumeroAfiliacion,
            'idCondicionGestante' => (string) $this->IdCondicionGestante,
            //'fechaUltimaRegla' => (string) ($this->IdCondicionGestante == self::GESTANTE ? optional($this->FechaUltimaRegla)->format('Ymd') : null ), // NO OBLIGATORIO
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

        if ($this->IdCondicionGestante == self::GESTANTE) {
            $data['fechaUltimaRegla'] = (string) optional($this->FechaUltimaRegla)->format('Ymd');
        }

        return $data;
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
            'idEtnia' => (string) $this->IdEtnia,
            'numHistoria' => (string) $this->NroArchivo,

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
            'idPais' => (string) optional($this->PersonalAtiendeRegistra->PaisReg)->Codigo,
            'idProfesion' => (string) str_pad($this->PersonalAtiendeRegistra->IdProfesionReg, 2, '0', STR_PAD_LEFT),
            'idCondicion' => (string) $this->PersonalAtiendeRegistra->IdCondicionReg, 
            
        ];
        
    }

    public function personalRegistraViewTrama(){
        $empleado = Empleado::with(['PaisProcedencia','TipoDocumento','CondicionEmpleado'])->find(auth()->id());
        return [
            'idTipoDoc' => (string) optional($empleado->TipoDocumento)->CodigoHIS,
            'numeroDoc' => (string) $empleado->NroDocumento,
            'apePaterno' => (string) $empleado->ApellidoPaterno,
            'apeMaterno' => (string) $empleado->ApellidoMaterno,
            'nombres' => (string) $empleado->Nombres,
            'fecNacimiento' => (string) $empleado->FechaNacimiento->format('Ymd'),
            'idGenero' => (string) optional($empleado->TipoSexo)->CodigoHis,
            'idPais' => (string) optional($empleado->PaisProcedencia)->Codigo,
            'idProfesion' => (string) str_pad(optional($empleado->TipoEmpleado)->TipoEmpleadoHIS, 2, '0', STR_PAD_LEFT),
            'idCondicion' => (string) optional($empleado->CondicionEmpleado)->IdCondicionHis, 
            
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
            'idProfesion' => (string) str_pad($this->PersonalAtiendeRegistra->IdProfesionAt, 2, '0', STR_PAD_LEFT),
            'idCondicion' => (string) $this->PersonalAtiendeRegistra->IdCondicionAt,
            
        ];
        
    }

    public function itemCita(){
        $actividades =  $this->Actividades->map(function($item){
            $labs = [];
            if($item->IdHisLab){
                array_push($labs, [
                    "codigo" => (string) $item->Lab1->Codigo,
                    "valor"  => $item->Lab1->Valor
                ]) ;
            }
            if($item->IdHisLab2){
                array_push($labs, [
                    "codigo" => (string) $item->Lab2->Codigo,
                    "valor"  => $item->Lab2->Valor
                ]) ;
            }
            if($item->IdHisLab3){
                array_push($labs, [
                    "codigo" => (string) $item->Lab3->Codigo,
                    "valor"  => $item->Lab3->Valor
                ]) ;
            }
            return [
                "tipoDiagnostico" => $item->TipoDx,
                "tipoItem" => $item->TipoItem,
                "codigoItem" => $item->Codigo,
                "labs" => $labs,  
            ];
        });

        return $actividades->toArray();
    }

    public function saveResponse($response, $trama, $action){

        $data = $response['res']['data'][0] ?? null;
        $citaMinsa = $data['idCita'] ?? null;
        $idPaquete = $response['res']['idPaquete'] ?? null;
        if($response['success'] /*&& $response['data']['estado']=='2'*/ && $citaMinsa ){ // estado 2 => migrado

            HisRespuesta::create([
                'IdHis' => $this->Id,
                'Trama' => json_encode($trama),
                'Respuesta' => json_encode($response['res']),
                'Accion' => $action,
                'IdEmpleado' => userId(),
                'Fecha' => now(),
            ]);

            if($action == HisAtencion::ACCION_ELIMINAR){

                $this->IdCitaMinsa = null;
                $this->IdEstado = HisEstado::CERRADO;
                $this->IdPaquete = null;

            }else {

                $this->IdCitaMinsa = $citaMinsa;
                $this->IdEstado = HisEstado::ENVIADO;
                $this->IdPaquete = $idPaquete;

            }

            $this->FechaEnvio = now();
            $this->IdUsuarioEnvio = userId();
            $this->Accion = $action;

            $this->save();
            $response['His'] = new HisResource($this);
        }else{
            $response['trama'] = $trama;
        }
        
        return $response;
    }

}
