<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

class Identidad extends ModelBase {

    protected $table = 'identidades';

    protected $primaryKey = 'IdIdentidad';

    protected $fillable = [

    ];

    protected $casts = [

    ];


    public static function findReniec($NroDocumento)
    {
        $client = new Client();

        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://tempuri.org/obtenerDatosCompletos'
        ];

        $body =
        '<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
            <soap:Header>
                <Credencialmq xmlns="http://tempuri.org/">
                <app>HJDC</app>
                <usuario>42910316</usuario>
                <clave>j4-3nM_4rC4</clave>
                </Credencialmq>
            </soap:Header>
            <soap:Body>
                <obtenerDatosCompletos xmlns="http://tempuri.org/">
                <nrodoc>'.$NroDocumento.'</nrodoc>
                </obtenerDatosCompletos>
            </soap:Body>
        </soap:Envelope>';

        $request = new Request('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx', $headers, $body);
        $res = $client->sendAsync($request)->wait();

        $code = $res->getStatusCode(); // Obtiene el código de estado HTTP
        $data = (string) $res->getBody(); // Obtiene el cuerpo de la respuesta

        if($code==200){
            $xml = str_replace('soap:', '', $data);
            $xml = simplexml_load_string($xml);
            $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;

            return [
                'state' => true,
                'data' => $data,
            ];

        }else {
            return [
                'state' => false,
                'message' => "Error estatus: {$code}",
            ];
        }
    }


    public static function dataMap()
    {
        return [
            ['id' => '0', 'name' => 'cod_error', 'descrip' => 'Código de error generado al procesar la consulta'],
            ['id' => '1', 'name' => 'vacio', 'descrip' => null],
            ['id' => '2', 'name' => 'numero_dni', 'descrip' => 'Número de DNI'],
            ['id' => '3', 'name' => 'digito_verificacion', 'descrip' => 'Dígito de verificación'],
            ['id' => '4', 'name' => 'apellido_paterno', 'descrip' => 'Apellido Paterno'],
            ['id' => '5', 'name' => 'apellido_materno', 'descrip' => 'Apellido Materno'],
            ['id' => '6', 'name' => 'apellido_casada', 'descrip' => 'Apellido de Casada'],
            ['id' => '7', 'name' => 'nombres', 'descrip' => 'Nombres'],
            ['id' => '8', 'name' => 'cod_ubi_cont_domi', 'descrip' => 'Código de ubigeo continente domicilio'],
            ['id' => '9', 'name' => 'cod_ubi_pais_domi', 'descrip' => 'Código de ubigeo país domicilio'],
            ['id' => '10', 'name' => 'cod_ubi_depa_domi', 'descrip' => 'Código de ubigeo departamento domicilio'],
            ['id' => '11', 'name' => 'cod_ubi_prov_domi', 'descrip' => 'Código de ubigeo provincia domicilio'],
            ['id' => '12', 'name' => 'cod_ubi_dist_domi', 'descrip' => 'Código de ubigeo distrito domicilio'],
            ['id' => '13', 'name' => 'undefined', 'descrip' => null],
            ['id' => '14', 'name' => 'cont_domi', 'descrip' => 'Continente domicilio'],
            ['id' => '15', 'name' => 'pais_domi', 'descrip' => 'País domicilio'],
            ['id' => '16', 'name' => 'depa_domi', 'descrip' => 'Departamento domicilio'],
            ['id' => '17', 'name' => 'prov_domi', 'descrip' => 'Provincia domicilio'],
            ['id' => '18', 'name' => 'dist_domi', 'descrip' => 'Distrito domicilio'],
            ['id' => '19', 'name' => 'estado_civil', 'descrip' => 'Estado civil del ciudadano'],
            ['id' => '20', 'name' => 'sexo', 'descrip' => 'Sexo'],
            ['id' => '21', 'name' => 'cod_ubi_cont_naci', 'descrip' => 'Código de ubigeo continente de nacimiento'],
            ['id' => '22', 'name' => 'cod_ubi_pais_naci', 'descrip' => 'Código de ubigeo país de nacimiento'],
            ['id' => '23', 'name' => 'cod_ubi_depa_naci', 'descrip' => 'Código de ubigeo departamento de nacimiento'],
            ['id' => '24', 'name' => 'cod_ubi_prov_naci', 'descrip' => 'Código de ubigeo provincia de nacimiento'],
            ['id' => '25', 'name' => 'cod_ubi_dist_naci', 'descrip' => 'Código de ubigeo distrito de nacimiento'],
            ['id' => '26', 'name' => 'cont_naci', 'descrip' => 'Continente de nacimiento'],
            ['id' => '27', 'name' => 'pais_naci', 'descrip' => 'País de nacimiento'],
            ['id' => '28', 'name' => 'depa_naci', 'descrip' => 'Departamento de nacimiento'],
            ['id' => '29', 'name' => 'prov_naci', 'descrip' => 'Provincia de nacimiento'],
            ['id' => '30', 'name' => 'dist_naci', 'descrip' => 'Distrito de nacimiento'],
            
            
            ['id' => '30', 'field' => 'dato30', 'name' => 'fecha_naci', 'descrip' => 'Fecha de nacimiento'],
            ['id' => '31', 'field' => 'dato31', 'name' => 'nombre_padre', 'descrip' => 'Nombres del padre'],
            ['id' => '32', 'field' => 'dato32', 'name' => 'nombre_madre', 'descrip' => 'Nombres de la madre'],
            ['id' => '33', 'field' => 'dato33', 'name' => 'fecha_inscripcion', 'descrip' => 'Fecha de inscripción'],
            ['id' => '34', 'field' => 'dato34', 'name' => 'fecha_expedicion', 'descrip' => 'Fecha de emisión'],
            ['id' => '35', 'field' => 'dato35', 'name' => 'restriccion', 'descrip' => 'Restricciones'],
            ['id' => '36', 'field' => 'dato36', 'name' => 'prefijo_direccion', 'descrip' => 'Prefijo dirección'],
            ['id' => '37', 'field' => 'dato37', 'name' => 'direccion', 'descrip' => 'Dirección'],
            ['id' => '38', 'field' => 'dato38', 'name' => 'numero_direccion', 'descrip' => 'Número dirección'],
            ['id' => '39', 'field' => 'dato39', 'name' => 'block_chalet', 'descrip' => 'Block o chalet'],
            ['id' => '40', 'field' => 'dato40', 'name' => 'interior', 'descrip' => 'Interior'],
            ['id' => '41', 'field' => 'dato41', 'name' => 'urbanizacion', 'descrip' => 'Urbanización'],
            ['id' => '42', 'field' => 'dato42', 'name' => 'etapa', 'descrip' => 'Etapa'],
            ['id' => '43', 'field' => 'dato43', 'name' => 'manzana', 'descrip' => 'Manzana'],
            ['id' => '44', 'field' => 'dato44', 'name' => 'lote', 'descrip' => 'Lote'],
            ['id' => '45', 'field' => 'dato45', 'name' => 'prefijo_block_chalet', 'descrip' => 'Prefijo de block o chalet'],
            ['id' => '46', 'field' => 'dato46', 'name' => 'prefijo_dep_piso_interior', 'descrip' => 'Prefijo de dpto. piso interior'],
            ['id' => '47', 'field' => 'dato47', 'name' => 'prefijo_urb_cond_resid', 'descrip' => 'Prefijo de urb cond resid'],
            ['id' => '48', 'field' => 'dato48', 'name' => 'reservado', 'descrip' => 'reservado'],
            ['id' => '49', 'field' => 'face_b64', 'name' => 'imagen', 'descrip' => 'Imagen en base64'],
            ['id' => '50', 'field' => 'sigh_b64', 'name' => 'firma', 'descrip' => 'Firma en base64'],
        ];
    }
}
