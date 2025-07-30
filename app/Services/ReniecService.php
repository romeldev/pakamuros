<?php

namespace App\Services;

use GuzzleHttp\Client;
use Modules\Common\Models\Parametro;
use GuzzleHttp\Psr7\Request;
use Modules\Log\Jobs\RegAuditReniec;
use Modules\Log\Services\ServiceNotifier;

class ReniecService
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

	public function search(string $document, $externalRequest = null)
    {
        $result = [ 'success' => false, 'message' => null, 'data' => null ];

        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://tempuri.org/obtenerDatosCompletos'
        ];

        $body = $this->buildSoapBody($document);

        $serviceNotifier = new ServiceNotifier('CONSULTA_RENIEC');

        try {
            $request = new Request('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx', $headers, $body);
            $response = $this->client->sendAsync($request)->wait();

            if ($response->getStatusCode() == 200) {

                $data = $this->parseXml((string) $response->getBody());
                $resCode = $data['cod_error'];
                $resMessage = $data['dato1'];

                $url = null;
                $module = null;
                $auditPayload = [];
                $appId = null;
                $userId = null;
                $userDoc = null;

                if($externalRequest === null) {
                    $user = auth()->user();
                    $urlModule = $this->getUrlAndModule(request()->headers->get('referer'));
                    $url = $urlModule[0];
                    $module = $urlModule[1];
                    $appId = "PAKAMUROS SOFT";
                    $userId = $user->IdEmpleado;
                    $userDoc = $user->NroDocumento;
                } else {
                    $url = $externalRequest['app_url'];
                    $module = $externalRequest['app_module']; 
                    $appId = $externalRequest['app_id'];
                    $userId = null;
                    $userDoc = $externalRequest['app_user'];
                }

                $auditPayload = $this->buildAuditPayload($appId, $userDoc, $document, $url, $module, $data);

                RegAuditReniec::dispatch($appId, $document, $url, $module, $userId, $userDoc, deviceName(), $resCode, $resMessage, $auditPayload);

                if($resCode == '0000') {
                    $result['success'] = true;
                    $result['data'] = $data;
                }else {
                    $result['message'] = 'RENIEC Response Code: '.$resCode;
                }

                if($resCode == '9991') {
                    $serviceNotifier->notifyError("credenciales de autenticación incorrectas");
                }else {
                    $serviceNotifier->notifyRecovery(); // notificar recuperacion
                }

            }else {
                $result['message'] = 'HTTP Status Code: '.$response->getStatusCode();
            }
        } catch (\Throwable $e) {
            $result['message'] = $e->getMessage();
            $serviceNotifier->notifyError("sin respuesta (CODE: {$e->getCode()})");
        }

        return $result;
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

    private function parseXml(string $response): array
    {
        $xml = str_replace('soap:', '', $response);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;

        return $this->fillData($data);
    }

    protected function fillData(array $data): array
    {
        $map = $this->dataMap();
        $clean = fn($v) => ($v === 'SIN DATOS' || is_null($v)) ? null : trim($v);

        $item = [];
        foreach ($map as $key => $var) {
            $item[$var['name']] = isset($data[$key]) ? $clean($data[$key]) : null;
        }

        return $item;
    }

    protected function buildAuditPayload($appId, $userDoc, string $documento, string $url, string $module, array $data): array
    {
        return [
            "idApp" => $appId,
            "usuario" => $userDoc,
            "ipUsuario" => deviceName(),
            "urlAplicativo" => $url,
            "moduloAplicativo" => $module,
            "tipoDocumentoConsulta" => "DNI",
            "numeroDocumentoConsulta" => $documento,
            "fechaHoraConsulta" => now()->format('d-m-Y H:i:s.v'),
            "respuestaConsulta" => $data['cod_error'],
            "observaciones" => $data['dato1']
        ];
    }

    protected function getUrlAndModule($referer): array
    {
        $url = substr($referer, 0, strpos($referer, 'spa') + 4);
        $module = 'Inicio';

        if ($referer) {
            $queryPos = strpos($referer, '?');
            $start = strpos($referer, 'spa') + 4;
            $length = $queryPos ? $queryPos - $start : strlen($referer) - $start;
            $module = trim(substr($referer, $start, $length)) ?: 'Inicio';
        }

        return [$url, $module];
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
                $module=substr($value, strpos($value,'spa') + 4, strlen($value) - (strpos($value, 'spa') + 4));
        }else{
            $module=substr($value, strpos($value,'spa') + 4, (strpos($value,'?')) - (strpos($value, 'spa') + 4));
        }

        return [$url, $module];
    }

    public static function decodeNombres($data)
	{
		$nombreParts = explode(' ', $data);

		$data = [
			'primer_nombre' => null,
			'segundo_nombre' => null,
			'tercer_nombre' => null,
		];

		if(count($nombreParts)==1){
            $data['primer_nombre'] = $nombreParts[0];
        }else if(count($nombreParts)==2){
            $data['primer_nombre'] = $nombreParts[0];
            $data['segundo_nombre'] = $nombreParts[1];
        }else if(count($nombreParts)==3){
            $data['primer_nombre'] = $nombreParts[0];
            $data['segundo_nombre'] = $nombreParts[1];
            $data['tercer_nombre'] = $nombreParts[2];
        }else {
            $data['primer_nombre'] = $nombreParts[0];
            $data['segundo_nombre'] = $nombreParts[1];
            $data['tercer_nombre'] = join(' ', array_slice($nombreParts, 2));
        }

		return $data;
	}
}
