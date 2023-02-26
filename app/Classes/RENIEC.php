<?php

namespace App\Classes;

use App\Classes\SOAP\SOAPPost;
use App\Models\Admision\Departamento;
use App\Models\Admision\Distrito;
use App\Models\Admision\Provincia;
use Carbon\Carbon;

class RENIEC
{

    public static function searchDNI($dni)
    {
        $data['dni'] = $dni;
        $persona = (object)[];

        $url = 'http://wsminsa.minsa.gob.pe/WSRENIEC_DNI/SerDNI.asmx';
        $action = 'http://tempuri.org/GetReniec';
        $soap = new SOAPPost($url, $action);
        $soap->createXmlUnsigned('WSRENIEC_DNI', $data);
        $xml = $soap->send();

        if($xml === false) {
            return $persona;
        }
        $values = (array)$xml->Body->GetReniecResponse->GetReniecResult->string;



        if (count($values) > 0) {
            $persona->NroDocumento = $values[21];
            $persona->ApellidoPaterno = $values[1];
            $persona->ApellidoMaterno = $values[2];
            $persona->Nombres = $values[3];
            $idReinec = (int)$values[6];
            $persona->IdDepartamento = $idReinec;
            $persona->IdDepartamentoDomicilio = needle(Departamento::findByIdReniec($persona->IdDepartamento))->IdDepartamento;
            $persona->IdPaisDomicilio = $persona->IdDepartamentoDomicilio ? 166 : null;
            $idReinec .= $values[7];
            $persona->IdProvincia = $idReinec;
            $persona->IdProvinciaDomicilio = needle(Provincia::findByIdReniec($idReinec))->IdProvincia;
            $idReinec .= $values[8];
            $persona->IdDistrito = $idReinec;
            $persona->IdDistritoDomicilio = needle(Distrito::findByIdReniec($idReinec))->IdDistrito;
            $persona->IdCentroPoblado = $values[9];
            $persona->Pais = $values[11];
            $persona->Departamento = $values[12];
            $persona->Provincia = $values[13];
            $persona->Distrito = $values[14];
            $persona->CentroPoblado = $values[15];
            $persona->DireccionDomicilio = $values[16];
            $persona->IdTipoSexo = (int)$values[17];
            $persona->FechaNacimiento = substr($values[18], 0, 4) . "-" . substr($values[18], 4, 2) . "-" . substr($values[18], 6, 2);
            $persona->Edad = Carbon::parse($persona->FechaNacimiento)->diffInYears(Carbon::now());
            $persona->IdTipoEdad = 1;
            $persona->EdadText = $persona->Edad.' años';
        }
        return $persona;
    }
}
