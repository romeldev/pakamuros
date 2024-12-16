<?php

namespace App\Services;

use App\Classes\MIGRATIONS;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Database\Eloquent\Model;
use App\Services\Reniec as ReniecService;


class Identidad extends Model
{
    // 43707693: persona con tres nombres

    public static function buscar($IdDocIdentidad, $NroDocumento, $busquedaLocal=true)
    {   
        if($busquedaLocal){
            $data = self::buscarLocal($IdDocIdentidad, $NroDocumento);
            if($data['success']) return $data;
        }
        
        if($IdDocIdentidad==DocIdentidad::DNI) { //SOLO DNI
            return  self::buscarReniec($NroDocumento);
        }
        else if($IdDocIdentidad==DocIdentidad::CARNET_EXT){
            
            return  MIGRATIONS::consultaCarnetExt($NroDocumento);

        }

        return [ 'success' => false, 'source' => 'NINGUNO', 'message'=> 'Servicio de consulta no disponible', 'data' => null ];
    }

    public static function buscarReniec($NroDocumento)
    {
        $result = ReniecService::consulta($NroDocumento);
        if($result['success']){

            $persona = Paciente::fillFromReniec($result['data']);
            $data = ['success' => true, 'source' => 'RENIEC', 'data' => $persona ];

        }else{

            $data = [ 'success' => false, 'source' => null, 'message'=> $result['message'],  'data' => null ];
        }
        return  $data;

    }

    public static function buscarLocal($IdDocIdentidad, $NroDocumento)
    {
        $paciente = Paciente::where([
            'IdDocIdentidad' => $IdDocIdentidad,
            'NroDocumento' => $NroDocumento,
        ])->first();

        if($paciente) {
            /*$data = [
                'IdDocIdentidad' => $paciente->IdDocIdentidad,
                'NroDocumento' => $paciente->NroDocumento,
                'ApellidoPaterno' => $paciente->ApellidoPaterno,
                'ApellidoMaterno' => $paciente->ApellidoMaterno,
                'PrimerNombre' => $paciente->PrimerNombre,
                'SegundoNombre' => $paciente->SegundoNombre,
                'TercerNombre' => $paciente->TercerNombre,
                'FechaNacimiento' => $paciente->FechaNacimiento,
                'IdTipoSexo' => $paciente->IdTipoSexo,
                'EdadText' => $paciente->EdadText,
                'Edad' => $paciente->Edad,
                'IdTipoEdad' => $paciente->IdTipoEdad,
                'Source' => 'local',
            ];
            return $data;*/
            
            $data = [ 'success' => true, 'source' => 'LOCAL', 'data' => $paciente ];
            return $data;
        }
        return  $data = [ 'success' => false];
    }

    public static function getIndexNombre($array, $index)
    {
        if($index==0) return $array[$index]?? null;

        if($index==1) return $array[$index]?? null;

        if($index==2 && count($array)>2) {
            $nombre = '';
            for($i=2; $i<count($array); $i++) {
                $nombre .= $array[$i].' ';
            }
            return trim($nombre);
        }

        return null;
    }
}
