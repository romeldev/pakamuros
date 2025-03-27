<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Modules\Common\Models\AuditoriaReniec;
use Modules\Common\Models\Parametro;
use Modules\Log\Jobs\RegAudit;
use Modules\Log\Jobs\RegAuditReniec;
use GuzzleHttp\Psr7\Request;

class Reniec0
{
    protected Client $client;
    protected string $app;
    protected string $user;
    protected string $password;

    public function __construct(Client $client)
    {
        $this->client = $client;
        $this->app = Parametro::findKey('RENIEC.APP');
        $this->user = Parametro::findKey('RENIEC.USUARIO');
        $this->password = Parametro::findKey('RENIEC.CLAVE');
    }

	public function consulta(string $document)
    {
        $result = [ 'success' => false, 'message' => null, 'data' => null ];

        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://tempuri.org/obtenerDatosCompletos'
        ];

        $body = $this->buildSoapBody($document);

        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }


        $request = new GuzzleRequest('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx', $headers, $body);
        $res = $client->sendAsync($request)->wait();


        $code = $res->getStatusCode(); // Obtiene el código de estado HTTP
        $data = (string) $res->getBody(); // Obtiene el cuerpo de la respuesta

		$codigo_error = '';
		$resp_error = '';

		if($code==200){
            $xml = str_replace('soap:', '', $data);
            $xml = simplexml_load_string($xml);
            $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;
			$data = self::fill($data);

			$codigo_error=$data['cod_error'];
			$resp_error=$data['dato1'];

            $refer=request()->headers->get('referer');
            [ $url, $module ] = self::getUrlAndPathFormRefer($refer);


			$payload=[
				"idApp"=>"Pakamuros",
				"usuario"=> trim(auth()->user()->DNI),
				"ipUsuario"=> deviceName(),
				"urlAplicativo"=>$url,
				"moduloAplicativo"=> $module,
				"tipoDocumentoConsulta"=> "DNI",
				"numeroDocumentoConsulta"=> $NroDocumento,
				"fechaHoraConsulta"=> now()->format('d-m-Y H:i:s.v'),
				"respuestaConsulta"=> $codigo_error,
				"observaciones"=> $resp_error
			];

            RegAuditReniec::dispatch($NroDocumento, $url, $module, auth()->id(), deviceName(), $codigo_error, $resp_error, $payload);

            RegAudit::dispatch(Auditoria::CONSULTAR, 'CONSULTA_RENIEC', $NroDocumento, auth()->id(), $payload, deviceName());

			$success = $data['cod_error']==='0000';

			if($success) {
                $result['success'] = true;
                $result['data'] = $data;
			}else {
                $result['message'] = "Error: {$data['cod_error']}";
			}
        }else {
            return [
                $result['message'] = "Error estatus: {$code}",
            ];
        }

    }

    private function buildSoapBody(string $document)
    {
        return '<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
            <soap:Header>
                <Credencialmq xmlns="http://tempuri.org/">
                <app>'.$this->app.'</app>
                <usuario>'.$this->user.'</usuario>
                <clave>'.$this->password.'</clave>
                </Credencialmq>
            </soap:Header>
            <soap:Body>
                <obtenerDatosCompletos xmlns="http://tempuri.org/">
                <nrodoc>'.$document.'</nrodoc>
                </obtenerDatosCompletos>
            </soap:Body>
        </soap:Envelope>';
    }

	public static function fill($data)
	{
		$map = self::dataMap();

		$item = [];

		$clearVal = function($value) {
			if($value==='SIN DATOS' || $value===null) return null;
			return trim($value);
		};

		foreach($map as $key => $var) {
			$item[$var['name']] = isset($data[$key])? $clearVal($data[$key]): null;
		}

		return $item;
	}

	public static function dataMap()
	{
		return [
			['id' => '0', 'name' => 'cod_error', 'descrip' => 'Código de error generado al procesar la consulta'],
			['id' => '1', 'name' => 'dato1', 'descrip' => null],
			['id' => '2', 'name' => 'numero_dni', 'descrip' => 'Número de DNI'],
			['id' => '3', 'name' => 'digito_verificacion', 'descrip' => 'Dígito de verificación'],
			['id' => '4', 'name' => 'apellido_paterno', 'descrip' => 'Apellido Paterno'],
			['id' => '5', 'name' => 'apellido_materno', 'descrip' => 'Apellido Materno'],
			['id' => '6', 'name' => 'apellido_casada', 'descrip' => 'Apellido de Casada'],
			['id' => '7', 'name' => 'nombres', 'descrip' => 'Nombres'],
			['id' => '8', 'name' => 'cod_cont_domi', 'descrip' => 'Código de ubigeo continente domicilio'],
			['id' => '9', 'name' => 'cod_pais_domi', 'descrip' => 'Código de ubigeo país domicilio'],
			['id' => '10', 'name' => 'cod_depa_domi', 'descrip' => 'Código de ubigeo departamento domicilio'],
			['id' => '11', 'name' => 'cod_prov_domi', 'descrip' => 'Código de ubigeo provincia domicilio'],
			['id' => '12', 'name' => 'cod_dist_domi', 'descrip' => 'Código de ubigeo distrito domicilio'],
			['id' => '13', 'name' => 'dato13', 'descrip' => null],
			['id' => '14', 'name' => 'cont_domi', 'descrip' => 'Continente domicilio'],
			['id' => '15', 'name' => 'pais_domi', 'descrip' => 'País domicilio'],
			['id' => '16', 'name' => 'depa_domi', 'descrip' => 'Departamento domicilio'],
			['id' => '17', 'name' => 'prov_domi', 'descrip' => 'Provincia domicilio'],
			['id' => '18', 'name' => 'dist_domi', 'descrip' => 'Distrito domicilio'],

			['id' => '19', 'name' => 'dato19', 'descrip' => null],
			['id' => '20', 'name' => 'estado_civil', 'descrip' => 'Estado civil del ciudadano'],
			['id' => '21', 'name' => 'dato21', 'descrip' => null],
			['id' => '22', 'name' => 'sexo', 'descrip' => 'Sexo'],

			['id' => '23', 'name' => 'cod_depa_naci', 'descrip' => 'Código de ubigeo departamento de nacimiento'],
			['id' => '24', 'name' => 'cod_prov_naci', 'descrip' => 'Código de ubigeo provincia de nacimiento'],
			['id' => '25', 'name' => 'cod_dist_naci', 'descrip' => 'Código de ubigeo distrito de nacimiento'],

			['id' => '26', 'name' => 'depa_naci', 'descrip' => 'Departamento de nacimiento'],
			['id' => '27', 'name' => 'prov_naci', 'descrip' => 'Provincia de nacimiento'],
			['id' => '28', 'name' => 'dist_naci', 'descrip' => 'Distrito de nacimiento'],

			['id' => '29', 'name' => 'fecha_naci', 'descrip' => 'Fecha de nacimiento'],
			['id' => '30', 'name' => 'nombre_padre', 'descrip' => 'Nombres del padre'],
			['id' => '31', 'name' => 'nombre_madre', 'descrip' => 'Nombres de la madre'],
			['id' => '32', 'name' => 'fecha_inscripcion', 'descrip' => 'Fecha de inscripción'],
			['id' => '33', 'name' => 'fecha_expedicion', 'descrip' => 'Fecha de emisión'],

			['id' => '34', 'field' => 'dato35', 'name' => 'restriccion', 'descrip' => 'Restricciones'],
			['id' => '35', 'field' => 'dato36', 'name' => 'prefijo_direccion', 'descrip' => 'Prefijo dirección'],
			['id' => '36', 'field' => 'dato37', 'name' => 'direccion', 'descrip' => 'Dirección'],

			['id' => '37', 'field' => 'dato38', 'name' => 'numero_direccion', 'descrip' => 'Número dirección'],
			['id' => '38', 'field' => 'dato39', 'name' => 'block_chalet', 'descrip' => 'Block o chalet'],
			['id' => '39', 'field' => 'dato40', 'name' => 'interior', 'descrip' => 'Interior'],
			['id' => '40', 'field' => 'dato41', 'name' => 'urbanizacion', 'descrip' => 'Urbanización'],
			['id' => '41', 'field' => 'dato42', 'name' => 'etapa', 'descrip' => 'Etapa'],
			['id' => '42', 'field' => 'dato43', 'name' => 'manzana', 'descrip' => 'Manzana'],
			['id' => '43', 'field' => 'dato44', 'name' => 'lote', 'descrip' => 'Lote'],
			['id' => '44', 'field' => 'dato45', 'name' => 'prefijo_block_chalet', 'descrip' => 'Prefijo de block o chalet'],
			['id' => '45', 'field' => 'dato46', 'name' => 'prefijo_dep_piso_interior', 'descrip' => 'Prefijo de dpto. piso interior'],
			['id' => '46', 'field' => 'dato47', 'name' => 'prefijo_urb_cond_resid', 'descrip' => 'Prefijo de urb cond resid'],
			['id' => '47', 'field' => 'foto', 'name' => 'imagen', 'descrip' => 'Imagen en base64'],
			['id' => '48', 'field' => 'firma', 'name' => 'firma', 'descrip' => 'Firma en base64'],
		];
	}

    public static function getUrlAndPathFormRefer($value)
    {
        $url = substr($value, 0, strpos($value,'spa') + 4);

        $queryPosition=strpos($value,'?');

        if ($queryPosition==0) {
            if(strlen($value) <= strpos($value,'spa') + 4)
                $module='Inicio';
            else
                $module=substr($value, strpos($value,'spa') + 4, strlen($refer) - (strpos($value, 'spa') + 4));
        }else{
            $module=substr($value, strpos($value,'spa') + 4, (strpos($value,'?')) - (strpos($value, 'spa') + 4));
        }

        return [$url, $module];
    }
}
