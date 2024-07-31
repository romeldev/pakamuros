<?php

namespace App\Classes;

use App\Services\ServicioMigrations;
use App\SIGH\Models\Common\Paciente;

class MIGRATIONS
{

    public static function consultaCarnetExt($nroDoc)
    {
        $values = ServicioMigrations::consultarDocumento($nroDoc);
        if($values['success']) {
            $values['data']['datosPersonales']['NroDocumento'] = $nroDoc;
            $data = self::fillDataApi($values);
            return [
                'success' => true,
                'code' => $values['code'],
                'message' => $values['message'],
                'data' => $data,
            ];
            return ;
        }
        return [
            'success' => false,
            'code' => $values['code'],
            'message' => $values['message'],
            'data' => null,
        ];
    }

    public static function fillDataApi($values){
        $data = Paciente::fillFromMigrations($values['data']['datosPersonales']);
        $data->CalMigratoria = $values['data']['datosPersonales']['calmigratoria'];
        $data->Nombres = $data->Nombres;
        return $data;
    }

    public static function fill($values, $nroDoc){ // no se usa
        $persona = (object)[];

        $datosPersonales = $values['datosPersonales'];
        /*$historialCarneExtranjeria = $values['historialCarneExtranjeria'];
        $historialDocumento = $values['historialDocumento'];
        $datosAfilicacion = $values['datosAfilicacion'];
        $imagenes = $values['imagenes'];
        $huellas = $values['huellas'];*/
        $persona->IdTipoDocumento   = 2;
        $persona->NroDocumento      = $nroDoc;
        $persona->ApellidoPaterno   = $datosPersonales['apepaterno'];
        $persona->ApellidoMaterno   = $datosPersonales['apematerno'];
        $persona->Nombres           = $datosPersonales['nombres'];
        $persona->PaisNacionalidad  = $datosPersonales['painacionalidad'];
        $persona->FechaInscripcion  = $datosPersonales['fecinscripcion'];
        $persona->FechaEmision      = $datosPersonales['fecemision'];
        $persona->FechaCaducidad    = $datosPersonales['feccaducidad'];
        $persona->FechaVencResidencia = $datosPersonales['fecvenresidencia'];
        $persona->OficinaMigratoria = $datosPersonales['ofimigratoria'];
        $persona->FechaNacimiento   = $datosPersonales['fecnacimiento'];
        $persona->PaisNacimiento    = $datosPersonales['painacimiento'];
        $persona->UbicacionActual   = $datosPersonales['ubiactual'];
        $persona->DomicilioActual   = $datosPersonales['domactual'];
        $persona->NroPasaporte      = $datosPersonales['numpasaporte'];
        $persona->EstadoCivil       = $datosPersonales['estcivil'];
        $persona->Sexo              = $datosPersonales['genero'];
        $persona->CalMigratoria     = $datosPersonales['calmigratoria'];

        return $persona;
    }

    
}
