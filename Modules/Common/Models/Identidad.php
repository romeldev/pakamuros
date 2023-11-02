<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

class Identidad extends ModelBase {

    protected $table = 'identidades';

    protected $primaryKey = 'IdIdentidad';

    const SERVICE_RENIEC = 'reniec';

    protected $fillable = [
        'NroDocumento',
        'DigitoVerificacion',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'ApellidoCasada',
        'Nombres',
        'CodUbiContDomi',
        'CodUbiPaisDomi',
        'CodUbiDepaDomi',
        'CodUbiProvDomi',
        'CodUbiDistDomi',
        'ContDomi',
        'PaisDomi',
        'DepaDomi',
        'ProvDomi',
        'DistDomi',
        'EstadoCivil',
        'Sexo',
        'CodUbiContNaci',
        'CodUbiPaisNaci',
        'CodUbiDepaNaci',
        'CodUbiProvNaci',
        'CodUbiDistNaci',
        'ContNaci',
        'PaisNaci',
        'DepaNaci',
        'ProvNaci',
        'DistNaci',
        'FechaNaci',
        'NombrePadre',
        'NombreMadre',
        'FechaInscripcion',
        'FechaExpedicion',
        'Restriccion',
        'prefijo_direccion',
        'Direccion',
        'NumeroDireccion',
        'BlockChalet',
        'Interior',
        'Urbanizacion',
        'Etapa',
        'Manzana',
        'Lote',
        'PrefijoBlockChalet',
        'PrefijoDepPisoInterior',
        'PrefijoUrbCondResid',
        'Reservado',
        'Imagen',
        'Firma',
        'Provider',
    ];

    protected $casts = [

    ];


    public static function search($NroDocumento): ?Identidad
    {
        $identidad = Identidad::where('NroDocumento', $NroDocumento)->first();

        // sincronizar data cada 1 hora basado en created_at
        if($identidad){

            if($identidad->updated_at->diffInHours(now())>1) {
                $res = self::fetchDataRenic($NroDocumento);
                if($res['status']){
                    $identidad->update($res['data']);
                }
                return $identidad;
            }else {
                return $identidad;
            }
        }else if($identidad==null){
            $res = self::fetchDataRenic($NroDocumento);
            if($res['status']){
                $identidad = Identidad::create($res['data']);
                return $identidad;
            }
        }
    }

    public static function fetchDataRenic($NroDocumento)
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

            if($data[0]=="0000"){
                $props = Identidad::mapData($data);
                return [
                    'status' => true,
                    'data' => $props,
                ];
            }else {
                return [
                    'status' => false,
                    'message' => "Error: {$data[0]}",
                ];
            }
        }else {
            return [
                'status' => false,
                'message' => "Error estatus: {$code}",
            ];
        }
    }

    public static function clearValue($value)
    {
        $value = (string) $value;
        if($value==='' || $value==='SIN DATOS'){
            return null;
        }else {
            return $value;
        }
    }

    public static function mapData($data)
    {
        $props = [
            'NroDocumento' => self::clearValue($data[2]),
            'DigitoVerificacion' => self::clearValue($data[3]),
            'ApellidoPaterno' => self::clearValue($data[4]),
            'ApellidoMaterno' => self::clearValue($data[5]),
            'ApellidoCasada' => self::clearValue($data[6]),
            'Nombres' => self::clearValue($data[7]),
            'CodUbiContDomi' => self::clearValue($data[8]),
            'CodUbiPaisDomi' => self::clearValue($data[9]),
            'CodUbiDepaDomi' => self::clearValue($data[10]),
            'CodUbiProvDomi' => self::clearValue($data[11]),
            'CodUbiDistDomi' => self::clearValue($data[12]),
            'ContDomi' => self::clearValue($data[13]),
            'PaisDomi' => self::clearValue($data[15]),
            'DepaDomi' => self::clearValue($data[16]),
            'ProvDomi' => self::clearValue($data[17]),
            'DistDomi' => self::clearValue($data[18]),
            'EstadoCivil' => self::clearValue($data[19]),
            'Sexo' => self::clearValue($data[20]),
            'CodUbiContNaci' => self::clearValue($data[21]),
            'CodUbiPaisNaci' => self::clearValue($data[22]),
            'CodUbiDepaNaci' => self::clearValue($data[23]),
            'CodUbiProvNaci' => self::clearValue($data[24]),
            'CodUbiDistNaci' => self::clearValue($data[25]),
            'ContNaci' => null,
            'PaisNaci' => null,
            'DepaNaci' => self::clearValue($data[26]),
            'ProvNaci' => self::clearValue($data[27]),
            'DistNaci' => self::clearValue($data[28]),
            'FechaNaci' => self::clearValue($data[29]),
            'NombrePadre' => self::clearValue($data[30]),
            'NombreMadre' => self::clearValue($data[31]),
            'FechaInscripcion' => self::clearValue($data[32]),
            'FechaExpedicion' => self::clearValue($data[33]),

            'Restriccion' => self::clearValue($data[34]),
            'PrefijoDireccion' => self::clearValue($data[35]),
            'Direccion' => self::clearValue($data[36]),

            'NumeroDireccion' => null,
            'BlockChalet' => null,
            'Interior' => null,
            'Urbanizacion' => null,
            'Etapa' => null,
            'Manzana' => null,
            'Lote' => null,
            'PrefijoBlockChalet' => null,
            'PrefijoDepPisoInterior' => null,
            'PrefijoUrbCondResid' => null,
            'Reservado' => null,

            'Imagen' => self::clearValue($data[47]),
            'Firma' => self::clearValue($data[48]),
        ];

        return $props;
    }


    public static function dataMap()
    {
        return collect([
            ['id' => '1', 'field' => 'dato1', 'name' => 'CodError', 'descrip' => 'Código de error generado al procesar la consulta'],
            ['id' => '2', 'field' => 'dato2', 'name' => 'NumeroDni', 'descrip' => 'Número de DNI'],
            ['id' => '3', 'field' => 'dato3', 'name' => 'DigitoCerificacion', 'descrip' => 'Dígito de verificación'],
            ['id' => '4', 'field' => 'dato4', 'name' => 'ApellidoPaterno', 'descrip' => 'Apellido Paterno'],
            ['id' => '5', 'field' => 'dato5', 'name' => 'ApellidoMaterno', 'descrip' => 'Apellido Materno'],
            ['id' => '6', 'field' => 'dato6', 'name' => 'ApellidoCasada', 'descrip' => 'Apellido de Casada'],
            ['id' => '7', 'field' => 'dato7', 'name' => 'Nombres', 'descrip' => 'Nombres'],
            ['id' => '8', 'field' => 'dato8', 'name' => 'CodUbiContDomi', 'descrip' => 'Código de ubigeo continente domicilio'],
            ['id' => '9', 'field' => 'dato9', 'name' => 'CodUbiPaisDomi', 'descrip' => 'Código de ubigeo país domicilio'],
            ['id' => '10', 'field' => 'dato10', 'name' => 'CodUbiDepaDomi', 'descrip' => 'Código de ubigeo departamento domicilio'],
            ['id' => '11', 'field' => 'dato11', 'name' => 'CodUbiProvDomi', 'descrip' => 'Código de ubigeo provincia domicilio'],
            ['id' => '12', 'field' => 'dato12', 'name' => 'CodUbiDistDomi', 'descrip' => 'Código de ubigeo distrito domicilio'],
            ['id' => '13', 'field' => 'dato13', 'name' => 'ContDomi', 'descrip' => 'Continente domicilio'],
            ['id' => '14', 'field' => 'dato14', 'name' => 'PaisDomi', 'descrip' => 'País domicilio'],
            ['id' => '15', 'field' => 'dato15', 'name' => 'DepaDomi', 'descrip' => 'Departamento domicilio'],
            ['id' => '16', 'field' => 'dato16', 'name' => 'ProvDomi', 'descrip' => 'Provincia domicilio'],
            ['id' => '17', 'field' => 'dato17', 'name' => 'DistDomi', 'descrip' => 'Distrito domicilio'],
            ['id' => '18', 'field' => 'dato18', 'name' => 'EstadoCivil', 'descrip' => 'Estado civil del ciudadano'],
            ['id' => '19', 'field' => 'dato19', 'name' => 'Sexo', 'descrip' => 'Sexo'],
            ['id' => '20', 'field' => 'dato20', 'name' => 'CodUbiContNaci', 'descrip' => 'Código de ubigeo continente de nacimiento'],
            ['id' => '21', 'field' => 'dato21', 'name' => 'CodUbiPaisNaci', 'descrip' => 'Código de ubigeo país de nacimiento'],
            ['id' => '22', 'field' => 'dato22', 'name' => 'CodUbiDepaNaci', 'descrip' => 'Código de ubigeo departamento de nacimiento'],
            ['id' => '23', 'field' => 'dato23', 'name' => 'CodUbiProvNaci', 'descrip' => 'Código de ubigeo provincia de nacimiento'],
            ['id' => '24', 'field' => 'dato24', 'name' => 'CodUbiDistNaci', 'descrip' => 'Código de ubigeo distrito de nacimiento'],
            ['id' => '25', 'field' => 'dato25', 'name' => 'ContNaci', 'descrip' => 'Continente de nacimiento'],
            ['id' => '26', 'field' => 'dato26', 'name' => 'PaisNaci', 'descrip' => 'País de nacimiento'],
            ['id' => '27', 'field' => 'dato27', 'name' => 'DepaNaci', 'descrip' => 'Departamento de nacimiento'],
            ['id' => '28', 'field' => 'dato28', 'name' => 'ProvNaci', 'descrip' => 'Provincia de nacimiento'],
            ['id' => '29', 'field' => 'dato29', 'name' => 'DistNaci', 'descrip' => 'Distrito de nacimiento'],
            ['id' => '30', 'field' => 'dato30', 'name' => 'FechaNaci', 'descrip' => 'Fecha de nacimiento'],
            ['id' => '31', 'field' => 'dato31', 'name' => 'NombrePadre', 'descrip' => 'Nombres del padre'],
            ['id' => '32', 'field' => 'dato32', 'name' => 'NombreMadre', 'descrip' => 'Nombres de la madre'],
            ['id' => '33', 'field' => 'dato33', 'name' => 'FechaInscripcion', 'descrip' => 'Fecha de inscripción'],
            ['id' => '34', 'field' => 'dato34', 'name' => 'FechaExpedicion', 'descrip' => 'Fecha de emisión'],
            ['id' => '35', 'field' => 'dato35', 'name' => 'Restriccion', 'descrip' => 'Restricciones'],
            ['id' => '36', 'field' => 'dato36', 'name' => 'PrefijoDireccion', 'descrip' => 'Prefijo dirección'],
            ['id' => '37', 'field' => 'dato37', 'name' => 'Direccion', 'descrip' => 'Dirección'],
            ['id' => '38', 'field' => 'dato38', 'name' => 'NumeroDireccion', 'descrip' => 'Número dirección'],
            ['id' => '39', 'field' => 'dato39', 'name' => 'BlockChalet', 'descrip' => 'Block o chalet'],
            ['id' => '40', 'field' => 'dato40', 'name' => 'Interior', 'descrip' => 'Interior'],
            ['id' => '41', 'field' => 'dato41', 'name' => 'Urbanizacion', 'descrip' => 'Urbanización'],
            ['id' => '42', 'field' => 'dato42', 'name' => 'Etapa', 'descrip' => 'Etapa'],
            ['id' => '43', 'field' => 'dato43', 'name' => 'Manzana', 'descrip' => 'Manzana'],
            ['id' => '44', 'field' => 'dato44', 'name' => 'Lote', 'descrip' => 'Lote'],
            ['id' => '45', 'field' => 'dato45', 'name' => 'PrefijoBlockChalet', 'descrip' => 'Prefijo de block o chalet'],
            ['id' => '46', 'field' => 'dato46', 'name' => 'PrefijoDepPisoInterior', 'descrip' => 'Prefijo de dpto. piso interior'],
            ['id' => '47', 'field' => 'dato47', 'name' => 'PrefijoUrbCondResid', 'descrip' => 'Prefijo de urb cond resid'],
            ['id' => '48', 'field' => 'dato48', 'name' => 'Reservado', 'descrip' => 'reservado'],
            ['id' => '49', 'field' => 'face_b64', 'name' => 'Imagen', 'descrip' => 'Imagen en base64'],
            ['id' => '50', 'field' => 'sigh_b64', 'name' => 'Firma', 'descrip' => 'Firma en base64'],
        ]);
    }
}
