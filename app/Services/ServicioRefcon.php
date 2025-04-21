<?php

namespace App\Services;

use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Http;
use Modules\Log\Models\ExternalApiStat;
use Modules\Refcon\Models\ConsultaRefcon;
use Modules\Refcon\Models\EstadoSolicitud;

class ServicioRefcon
{
	protected $ipClient;

	protected $username;

	protected $urlIntegra;

	protected $urlInterop;

	protected $password;

	function __construct()
	{
		$this->ipClient = '190.119.93.164'; //param('REFCON.IP_CLIENT');
		$this->username = 'USR_00004210'; //param('REFCON.USERNAME');
		$this->password = 'demo@2025@';

		$this->urlIntegra = 'https://dservicios.minsa.gob.pe/mcs-servicios-refcon'; //param('REFCON.URL_INTEGRA');
		$this->urlInterop = 'https://dservicios.minsa.gob.pe/mcs-servicios-refcon'; //param('REFCON.URL_INTEROP');
	}

	public function http($method, $url, $params=[])
	{
		return Http::withHeaders([
			'ipclient' => $this->ipClient,
			'username' => $this->username,
			'password' => $this->password,
			'Content-Type' => 'application/json',
		])->{$method}($url, $params);
	}

	public function generaReferencia($data)
	{
		$slug = 'refcon/integracion/v1.0/referencia/saveReferencia';

		$url = $this->urlIntegra.'/'.$slug;

		try {
			$res = $this->http('post', $url, $data);

			if($res->status()==200){
				$data = $res->json();
				$codigo = $data['respuesta']['codRespuesta'];
				$message = $data['respuesta']['mensajeRespuesta'];


				// "respuesta": {
				// 	"codRespuesta": "0000",
				// 	"mensajeRespuesta": "Registro satisfactorio"
				// },
				// "idReferencia": "1364258",
				// "nro_referencia": "004210-0001"

				//eliminar la clave "respuesta" del array data
				unset($data['respuesta']);

				return [
					'success' => $codigo==='0000',
					'code' => $codigo,
					'message' => $message,
					'data' => $data,
				];
			}else{
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	public function generarContrareferencia($data)
	{
		$slug = 'refcon/integracion/v1.0/contrareferencia/saveContrareferencia';

		$url = $this->urlIntegra.'/'.$slug;

		// $url = 'https://dservicios.minsa.gob.pe/mcs-sihce-refcon/'.$slug;

		dd('no enviar');

		try {
			$res = $this->http('post', $url, $data);

			if($res->status()==200){
				// $response = $this->fakeContrareferenciaResponse($data);
				$response = $res->json();

				$codigo = $response['respuesta']['codRespuesta'];
				$message = $response['respuesta']['mensajeRespuesta'];
				unset($response['respuesta']);
				return [
					'success' => $codigo==='0000',
					'code' => $codigo,
					'message' => $message,
					'data' => $response,
				];
			}else{

				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error HTTP - '.$res->status().': \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception: '.$e->getMessage()
			];
		}
	}

	public function consultaReferenciaPaciente($CodEstabDestino, $IdTipoDocumento, $NroDocumento)
	{
		// dd([
		// 	'CodEstabDestino' => $CodEstabDestino,
		// 	'IdTipoDocumento' => $IdTipoDocumento,
		// 	'NroDocumento' => $NroDocumento,
		// ]);

		//$slug = 'refcon/integracion/v1.0/referencia/consultaReferenciaPaciente';
		$slug = 'servicio/v1.0.0/consultaReferencia';

		$url = $this->urlIntegra.'/'.$slug;

		$body = [
			'establecimientoDestino' => fill($CodEstabDestino, '0', 8),
			'numerodocumento' => $NroDocumento,
			'tipodocumento' => $IdTipoDocumento,
			'pagina' => '1',
			'limite' => '3'
		];

		try {
			$res = $this->http('post', $url, $body);

			if($res->status()==200){
				$data = $res->json();
				$codigo = $data['codigo'];
				$message = $this->getError('consultaReferencia', $codigo);
				$data = $data['datos'] ?? '';
				$success = $codigo==='0000';

                ExternalApiStat::create([
                    'service_name' => 'refcon',
                    'query_type' => 'search_reference',
                    'document_number' => $NroDocumento,
                    'search_params' => $body,
                    'was_successful' => $success,
                    'response_code' => $codigo,
                    'error_message' => $success ? null : $message,
                    'requested_at' => now(),
                ]);

				if($success) $data = $this->collectionConsultas($data);

				return [
					'success' => $success,
					'code' => $codigo,
					'message' => $message,
					'data' => $data,
				];
			}else{
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	public function collectionConsultas($data)
	{
		$consultas = new Collection();
		foreach ($data as $item) {
			$consulta = ConsultaRefcon::fillFromApi($item);
			$consultas->push($consulta);
		}

		// $consultas->load([
		// 	'Estado',
		// 	'UpsOrigen',
		// 	'UpsDestino',
		// 	'EstabOrigen',
		// 	'Especialidad',
		// ]);

		return $consultas;
	}

	public function consultaReferencia($CodEstabDestino, $IdTipoDocumento, $NroDocumento)
	{
		$slug = '/refcon/integracion/v1.0/referencia/consultaReferencia';

		$url = $this->urlIntegra.'/'.$slug;

		$data = [
			'establecimientoDestino' => fill($CodEstabDestino, '0', 8),
			'numerodocumento' => $NroDocumento,
			'tipodocumento' => $IdTipoDocumento
		];

		try {
			$res = $this->http('post', $url, $data);

			if($res->status()==200){
				$data = $res->json();
				$codigo = $data['codRespuesta'];
				$message = $this->getError('consultaReferencia', $codigo);

				return [
					'success' => $codigo==='0000',
					'code' => $codigo,
					'message' => $message,
					'data' => $data['referencia'],
				];
			}else{
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	public function estadoReferencia($IdReferencia)
	{
		$slug = '/refcon/integracion/v1.0/referencia/estadoReferencia';

		$url = $this->urlIntegra.'/'.$slug;

		$data = [
			'idReferencia' => $IdReferencia,
		];

		try {
			$res = $this->http('get', $url, $data);

			if($res->status()==200){
				$data = $res->json();
				$codigo = $data['codigo_respuesta'];
				$message = $codigo==='0000'? 'Operación correcta' : ($codigo==='0001'? 'No se encontró registro' : 'Error desconocido');
				return [
					'success' => $codigo==='0000',
					'code' => $codigo,
					'message' => $message,
					'data' => $data['referencia'],
				];
			}else{
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	public function getError($context, $codigo)
	{
		$error = null;
		if($context=='interop'){
			$error = collect(static::errorsInterop())->where('Codigo', $codigo)->first();
		}else if($context=='integra'){
			$error = collect(static::errorsIntegra())->where('Codigo', $codigo)->first();
		}else if($context=='integra'){
			$error = collect(static::errorsIntegra())->where('Codigo', $codigo)->first();
		}else if($context=='consultaReferencia'){
			$error = collect(static::errorsConsultaReferencia())->where('Codigo', $codigo)->first();
		}

		return $error? $error['Descripcion'] : 'Error '.$codigo.' desconocido.';
	}

	public function fetchUpsByEstab($IdEstab)
	{
		$api = $this->urlIntegra.'/refcon/integracion/v1.0/referencia/listadoUps/'.$IdEstab;
		$res = $this->http('get', $api);

		if($res->status()==200){
			$data = $res->json();
			$codigo = $data['codigo_respuesta'];
			return [
				'success' => true,
				'code' => $codigo,
				'message' => $this->getError('interop', $codigo),
				'data' => $data['codigos_servicios_ups'],
			];
		}else{
			return [
				'success' => false,
				'code' => $codigo,
				'message' => 'Error ['.$res->status().']: \n'.$res->body(),
			];
		}
	}

	public function fetch($method, $url, $params=[], $type='interop')
    {
		try {
			$headers = [
				'ipclient' => $this->ipClient,
				'username' => $this->username,
				'Content-Type' => 'application/json',
			];

			$res = Http::withHeaders($headers)->{$method}($url, $params);

			if($res->status()===200){
				$data = $res->json();

				$codigo = null;
				if($type=='interop') $codigo = $data['codigo'];
				if($type=='integra') $codigo = $data['codigo_respuesta'];

				if($type==='interop') $error = collect(static::errorsInterop())->where('Codigo', $codigo)->first();
				if($type==='integra') $error = collect(static::errorsIntegra())->where('Codigo', $codigo)->first();

				$message = $error? $error['Descripcion'] : 'Error '.$codigo.' desconocido.';

				if($codigo==='0000'){
					return [
						'success' => true,
						'code' => $codigo,
						'message' => $message,
						'data' => $data['data'],
					];
				}else {
					return [
						'success' => false,
						'code' => $codigo,
						'message' => $message,
					];
				}
			}else {
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}
		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
    }

	public function fetchInterop($method, $slug, $params=[])
	{
		$api = $this->urlInterop.'/'.$slug;
		return $this->fetch($method, $api, $params, 'interop');
	}

	public function fetchIntegra($method, $slug, $params=[])
	{
		$api = $this->urlIntegra.'/'.$slug;
		return $this->fetch($method, $api, $params, 'integra');
	}


	public static function errorsConsultaReferencia()
	{
		return [
			[ 'Codigo' => '0000', 'Descripcion' => 'Operación correcta' ],
			[ 'Codigo' => '0001', 'Descripcion' => 'No se encontró registro' ],
			[ 'Codigo' => '1001', 'Descripcion' => 'Ingresar tipo documento del paciente' ],
			[ 'Codigo' => '1002', 'Descripcion' => 'Ingresar numero documento del paciente' ],
			[ 'Codigo' => '1003', 'Descripcion' => 'Ingresar el establecimiento de destino' ],
			[ 'Codigo' => '9000', 'Descripcion' => 'Error del servicio' ],
			[ 'Codigo' => '6000', 'Descripcion' => 'Error de validacion de campos requeridos, formatos y valores' ],
		];
	}

	public static function errorsInterop()
	{
		return [
			['Codigo' => '0000', 'Descripcion' =>	"Resultado satisfactorio" ],
			['Codigo' => '0001', 'Descripcion' =>	"No se encontrador datos." ],
		];
	}

	public static function errorsIntegra()
	{
		return [
			['Codigo' => '0000', 'Descripcion' =>	"Registro satisfactorio" ],
			['Codigo' => '0100', 'Descripcion' =>	"No ha ingresado el valor de 'idtipodoc' del paciente." ],
			['Codigo' => '0101', 'Descripcion' =>	"No ha ingresado el valor de 'numdoc' del paciente." ],
			['Codigo' => '0102', 'Descripcion' =>	"No ha ingresado el valor de 'apelpatpac' del paciente." ],
			['Codigo' => '0104', 'Descripcion' =>	"No ha ingresado el valor de 'nombpac' del paciente." ],
			['Codigo' => '0105', 'Descripcion' =>	"No ha ingresado el valor de 'fechnacpac' del paciente." ],
			['Codigo' => '0106', 'Descripcion' =>	"No ha ingresado el valor de 'idsexo' del paciente" ],
			['Codigo' => '0107', 'Descripcion' =>	"No ha ingresado el valor de 'nrohis' del paciente." ],
			['Codigo' => '0108', 'Descripcion' =>	"Se requiere el valor de 'ubigeoreniec' y/o 'ubigeoactual' " ],
			['Codigo' => '0109', 'Descripcion' =>	"No ha ingresado el valor de 'direccion' del paciente." ],
			['Codigo' => '0110', 'Descripcion' =>	"No ha ingresado el valor de 'idtipodocref' del personal que refiere." ],
			['Codigo' => '0111', 'Descripcion' =>	"No ha ingresado el valor de 'numdocref' del personal que refiere." ],
			['Codigo' => '0112', 'Descripcion' =>	"No ha ingresado el valor de 'apelpatrefiere' del personal que refiere." ],
			['Codigo' => '0114', 'Descripcion' =>	"No ha ingresado el valor de 'nombperrefiere' del personal que refiere." ],
			['Codigo' => '0115', 'Descripcion' =>	"No ha ingresado el valor de 'fechanacrefiere' del personal que refiere." ],
			['Codigo' => '0116', 'Descripcion' =>	"No ha ingresado el valor de 'idcolegioref' del personal que refiere." ],
			['Codigo' => '0117', 'Descripcion' =>	"No ha ingresado el valor de 'idprofesionref' del personal que refiere." ],
			['Codigo' => '0118', 'Descripcion' =>	"No ha ingresado el valor de 'idsexorefiere' del personal que refiere." ],
			['Codigo' => '0119', 'Descripcion' =>	"No ha ingresado el valor de 'idtipodoc' del personal del establecimiento." ],
			['Codigo' => '0120', 'Descripcion' =>	"No ha ingresado el valor de 'numdoc' del personal del establecimiento." ],
			['Codigo' => '0121', 'Descripcion' =>	"No ha ingresado el valor de 'apelpata' del personal del establecimiento." ],
			['Codigo' => '0123', 'Descripcion' =>	"No ha ingresado el valor de 'nombper' del personal del establecimiento." ],
			['Codigo' => '0124', 'Descripcion' =>	"No ha ingresado el valor de 'fechanac' del personal del establecimiento." ],
			['Codigo' => '0125', 'Descripcion' =>	"No ha ingresado el valor de 'idcolegio' del personal del establecimiento." ],
			['Codigo' => '0126', 'Descripcion' =>	"No ha ingresado el valor de 'idprofesion' del personal del establecimiento." ],
			['Codigo' => '0127', 'Descripcion' =>	"No ha ingresado el valor de 'idsexo' del personal del establecimiento." ],
			['Codigo' => '0128', 'Descripcion' =>	"El valor de 'resumeanamnesis' de la cita debe ser mayor o igual a 30 caracteres." ],
			['Codigo' => '1029', 'Descripcion' =>	"El valor de 'resumeexfisico' de la cita debe ser mayor o igual a 30 caracteres." ],
			['Codigo' => '0130', 'Descripcion' =>	"No ha ingresado el valor 'id_financiador' de la cita." ],
			['Codigo' => '0131', 'Descripcion' =>	"No ha ingresado el valor de 'num_afil' de la cita cuando el id_financiador = 2." ],
			['Codigo' => '0132', 'Descripcion' =>	"No ha ingresado el valor de 'temperatura'." ],
			['Codigo' => '0133', 'Descripcion' =>	"Paciente mayor de 12 años. Ingrese los valores de 'presion_arterial_sistolica' y 'presion_arterial_diastolica'." ],
			['Codigo' => '0134', 'Descripcion' =>	"No ha ingresado el valor de 'frecuencia_cardiaca'." ],
			['Codigo' => '0135', 'Descripcion' =>	"No ha ingresado el valor de 'frecuencia_respiratoria'." ],
			['Codigo' => '0136', 'Descripcion' =>	"Se debe ingresar por lo menos un diagnostico." ],
			['Codigo' => '0137', 'Descripcion' =>	"No ha ingresado el valor de 'diagnostico'." ],
			['Codigo' => '0138', 'Descripcion' =>	"No ha ingresado el valor de 'tipo_diagnostico'." ],
			['Codigo' => '0139', 'Descripcion' =>	"No ha ingresado el valor de 'idestabOrigen'." ],
			['Codigo' => '0140', 'Descripcion' =>	"No ha ingresado el valor de 'idestabDestino'." ],
			['Codigo' => '0141', 'Descripcion' =>	"No ha ingresado el valor de 'idupsOrigen'." ],
			['Codigo' => '0142', 'Descripcion' =>	"No ha ingresado el valor de 'idupsDestino'." ],
			['Codigo' => '0143', 'Descripcion' =>	"El código de especialidad no se encuentra activo." ],
			['Codigo' => '0144', 'Descripcion' =>	"No ha ingresado el valor de 'fecha_solicitud_referencia'." ],
			['Codigo' => '0145', 'Descripcion' =>	"No ha ingresado el valor de 'hora_solicitud_referencia'." ],
			['Codigo' => '0146', 'Descripcion' =>	"No ha ingresado el valor de 'id_tipo_atencion'." ],
			['Codigo' => '0147', 'Descripcion' =>	"No ha ingresado el valor de 'id_envio'." ],
			['Codigo' => '0148', 'Descripcion' =>	"Inconsistencia en el valor de 'condicion_paciente'." ],
			['Codigo' => '0149', 'Descripcion' =>	"No ha ingresado el valor de 'fg_registro'." ],
			['Codigo' => '0150', 'Descripcion' =>	"No ha ingresado el valor de 'idmotivoref'." ],
			['Codigo' => '0151', 'Descripcion' =>	"No ha ingresado el valor de 'obsmotivoref'." ],
			['Codigo' => '0152', 'Descripcion' =>	"No ha ingresado el valor de 'idTipoTransporte'." ],
			['Codigo' => '0154', 'Descripcion' =>	"Uno de los diagnósticos tiene menos de 4 caracteres." ],
			['Codigo' => '0155', 'Descripcion' =>	"El valor del campo 'temperatura' se encuentra fuera de rango." ],
			['Codigo' => '0156', 'Descripcion' =>	"El valor del campo 'presion_arterial_sistolica' se encuentra fuera de rango." ],
			['Codigo' => '0157', 'Descripcion' =>	"El valor del campo 'presion_arterial_diastolica' se encuentra fuera de rango." ],
			['Codigo' => '0158', 'Descripcion' =>	"El valor del campo 'frecuencia_cardiaca' se encuentra fuera de rango." ],
			['Codigo' => '0159', 'Descripcion' =>	"El valor del campo 'frecuencia_respiratoria' se encuentra de rango." ],
			['Codigo' => '0160', 'Descripcion' =>	"No se ha ingresado el valor de 'codEspecialidad'." ],
			['Codigo' => '0161', 'Descripcion' =>	"Inconsistencia en el valor de 'celularpac',debe comenzar con 9" ],
			['Codigo' => '0162', 'Descripcion' =>	"Inconsistencia en el valor de 'correopac',debe contener '@' y '.'" ],
			['Codigo' => '0163', 'Descripcion' =>	"Inconsistencia en el valor de 'idupsOrigen'" ],
			['Codigo' => '0164', 'Descripcion' =>	"Inconsistencia en el valor de 'idupsdestino'" ],
			['Codigo' => '0165', 'Descripcion' =>	"Error en formato de hora HH24:MI:SS" ],
			['Codigo' => '0170', 'Descripcion' =>	"No ha ingresado 1 o más campos del objeto general: paciente, responsable_referencia, persona_establecimiento, cita, diagnostico, datos_referencia" ],
			['Codigo' => '0200', 'Descripcion' =>	"Error en formato de fecha yyyyMMdd" ],
			['Codigo' => '0202', 'Descripcion' =>	"Error en los datos ingresados." ],
			['Codigo' => '9000', 'Descripcion' =>	"Error al procesar información." ],
		];
	}


	public function fakeContrareferenciaResponse($data)
	{
		$CodigoEstabOrigen = $data['datosContrareferencia']['idestabOrigen'];
		$IdReferencia = $data['datosContrareferencia']['idreferencia'];

		$Correlativo = str_pad(rand(1, 1000), 5, '0', STR_PAD_LEFT);

		$response = [
			'respuesta' => [
				'codRespuesta' => '0000',
				'mensajeRespuesta' => 'Registro satisfactorio'
			],
			'idReferencia' => $IdReferencia,
			'nro_contrareferencia' => $CodigoEstabOrigen.'-'.$Correlativo
		];

		return $response;
	}
}