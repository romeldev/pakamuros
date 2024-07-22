<?php

namespace App\Services;

use App\Classes\MIGRATIONS;
use App\Classes\RENIEC;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\DocIdentidad;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Services\Reniec as ReniecService;


class Identidad extends Model
{
    // 43707693: persona con tres nombres

    public static function buscar($IdDocIdentidad, $NroDocumento)
    {
        $data = self::buscarLocal($IdDocIdentidad, $NroDocumento);

        if($data==null && $IdDocIdentidad==DocIdentidad::DNI) { //SOLO DNI
            $data = self::buscarReniec($NroDocumento);
        }
        else if($data==null && $IdDocIdentidad==DocIdentidad::CARNET_EXT){
            $data = MIGRATIONS::consultaCarnetExt($NroDocumento);
        }

        return $data;
    }

    public static function buscarReniec($NroDocumento)
    {
        $result = ReniecService::consulta($NroDocumento);
        if($result['success']){
            $persona = Paciente::fillFromReniec($result['data']);
            $data = [
                'IdDocIdentidad' => $persona->IdDocIdentidad,
                'NroDocumento' => $persona->NroDocumento,
                'ApellidoPaterno' => $persona->ApellidoPaterno,
                'ApellidoMaterno' => $persona->ApellidoMaterno,
                'PrimerNombre' => $persona->PrimerNombre,
                'SegundoNombre' => $persona->SegundoNombre,
                'TercerNombre' => $persona->TercerNombre,
                'FechaNacimiento' => $persona->FechaNacimiento,
                'EdadText' => $persona->EdadText,
                'IdTipoEdad' => $persona->IdTipoEdad,
                'Edad' => $persona->Edad,
                'Source' => 'reniec',
                'IdTipoSexo' => $persona->IdTipoSexo,
            ];
            return $data;
        }
        return null;

        // $result = RENIEC::searchDNI($NroDocumento);
        // $persona = count((array)$result)? $result: null;
        // if($persona) {
        //     $nombres = explode(' ', $persona->Nombres);
        //     $data = [
        //         'IdDocIdentidad' => DocIdentidad::DNI,
        //         'NroDocumento' => $persona->NroDocumento,
        //         'ApellidoPaterno' => $persona->ApellidoPaterno,
        //         'ApellidoMaterno' => $persona->ApellidoMaterno,
        //         'PrimerNombre' => self::getIndexNombre($nombres, 0),
        //         'SegundoNombre' => self::getIndexNombre($nombres, 1),
        //         'TercerNombre' => self::getIndexNombre($nombres, 2),
        //         'FechaNacimiento' => Carbon::createFromFormat('Y-m-d h:i:s', $persona->FechaNacimiento.' 00:00:00'),
        //         'EdadText' => $persona->EdadText,
        //         'IdTipoEdad' => $persona->IdTipoEdad,
        //         'Edad' => $persona->Edad,
        //         'Source' => 'reniec',
        //     ];
        //     return $data;
        // }
        // return null;
    }

    public static function buscarLocal($IdDocIdentidad, $NroDocumento)
    {
        $paciente = Paciente::where([
            'IdDocIdentidad' => $IdDocIdentidad,
            'NroDocumento' => $NroDocumento,
        ])->first();

        if($paciente) {
            $data = [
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
            return $data;
        }
        return null;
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
