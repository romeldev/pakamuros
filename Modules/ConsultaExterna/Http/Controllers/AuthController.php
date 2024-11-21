<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Log;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use DateTime;
use Carbon\Carbon;




class AuthController extends Controller
{
    public function authGetToken()
    {

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://dcenter.pakamuros.pe/oauth/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => 0, // Desactiva la verificación SSL en entornos de desarrollo
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'client_id' => '9d5a955f-6815-4080-bc7f-e407bea04325',
                'client_secret' => 'Dz8cfSdRl6OxJoqbmTVswyGShh14vl9TSYILaAtV',
                'grant_type' => 'client_credentials'
            ]),
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            // Error en cURL
            return response()->json(['error' => 'Fallo el envío o guardado de token: ' . curl_error($curl)], 401);
        }

        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $data = json_decode($response, true);

        if ($httpCode == 200 && isset($data['access_token'])) {

            return response()->json([
                'message' => 'Token almacenado',
                'token' => $data['access_token']
            ]);
        } else {
            // Maneja cualquier error de la respuesta
            return response()->json(['error' => 'Fallo el envío o guardado de token'], 401);
        }
    }

    public function generarSolicitud(Request $request)
    {
        // Recupera el token desde el cuerpo de la solicitud
        $token = $request->token;
    

        // Inicializa cURL
        $curl = curl_init();
    
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://dcenter.pakamuros.pe/api/interop/solicitudes',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => 0, // Desactiva la verificación SSL en desarrollo
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token, // Añade el token como Bearer
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'tipo_id' => '1',
                'pac_tipo_documento_id' => '1',
                'pac_numero_documento' => $request->pac_numero_documento,
                'sol_tipo_documento_id' => '1',
                'sol_numero_documento' => $request->sol_numero_documento,
                'sol_ipress_codigo' => '00007686',
                'sol_upss_codigo' => '222500',
                'sol_tiempo' => $request->tiempoAtencion,
                // 'sol_tiempo' => '1'
                
            ]),
        ]);
    
        // Ejecuta la solicitud
        $response = curl_exec($curl);

        // Verifica si hubo un error en cURL
        if (curl_errno($curl)) {
            return response()->json(['error' => 'Error en la solicitud: ' . curl_error($curl)], 401);
        }
 
        // Obtiene el código de estado HTTP de la respuesta
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Decodifica la respuesta JSON
        $data = json_decode($response, true);  
   

        // Verifica si la solicitud fue exitosa
        if ($httpCode == 201) {

            $fechaInicio = Carbon::createFromFormat('Y-m-d H:i', $data['data']['created_at']);
            $formattedFechaInicio = $fechaInicio->format('d/m/Y H:i:s');
            $fechaTermino = Carbon::createFromFormat('Y-m-d H:i', $data['data']['expires_at']);
            $formattedFechaTermino = $fechaTermino->format('d/m/Y H:i:s');

            DB::table('Solicitudes')->insert([
                'IdSolicitud' => $data['data']['id'],
                'Estado' => '1',
                // 'FechaInicio' => $data['data']['created_at'], 
                'FechaInicio' => $formattedFechaInicio,
                'FechaTermino' => $formattedFechaTermino,
                // 'FechaTermino' => $data['data']['expires_at']->format('Y-m-d H:i:s'),
                'documentoPaciente' => $request->pac_numero_documento,
                'documentoEmpleado' => $request->sol_numero_documento,
            ]);
            


            return response()->json([
                'message' => 'Solicitud generada',
                'data' => $data['data'] ?? null // Ajusta según la estructura de la respuesta
                
            ]);
        } else {
            // Maneja cualquier error de la respuesta
            return response()->json(['error' => 'Fallo el envío o guardado de solicitud'], 401);
        }
    }

    public function generarAtencìones(Request $request)
    {
        // Recupera el token y el id de la solicitud desde el cuerpo de la solicitud
        $token = $request->token;
        $idsolicitud = $request->idsolicitud;

        // Inicializa cURL
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://dcenter.pakamuros.pe/api/interop/atenciones',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => 0, // Desactiva la verificación SSL en desarrollo
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token, // Añade el token como Bearer
            ],
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'solicitud_id' => $idsolicitud
            ]),
        ]);

        // Ejecuta la solicitud
        $response = curl_exec($curl);

        // Verifica si hubo un error en cURL
        if (curl_errno($curl)) {
            return response()->json(['error' => 'Error en la solicitud: ' . curl_error($curl)], 401);
        }

        // Obtiene el código de estado HTTP de la respuesta
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Decodifica la respuesta JSON
        $data = json_decode($response, true);

        // Verifica si la solicitud fue exitosa
        if ($httpCode == 200) {
            // Aquí se transforman los datos
            $data['data'] = array_map(function ($item) {
                // Se obtiene el nombre de la especialidad basándose en el código 'upss_codigo'
                $upssCodigo = $item['upss_codigo'];
              
                // Elimina los ceros a la izquierda pero solo tres, asegurando que quede '04210'
                $ipressCodigo = $item['ipress_codigo'];
                if (strlen($ipressCodigo) > 5) {
                    // Elimina solo los 3 primeros ceros si hay más de 5 caracteres
                    $ipressCodigo = substr($ipressCodigo, -5); // Toma los últimos 5 caracteres
                }
                // $cpmsCodigo = $item['cpms_codigo'];
                // Se obtiene el código `cpms_codigo` del primer elemento en 'solicitudes'
                $cpmsCodigo = null;
                if (isset($item['solicitudes']) && is_array($item['solicitudes'])) {
                    // Obtiene el primer valor de 'cpms_codigo' dentro de 'solicitudes'
                    $firstSolicitud = reset($item['solicitudes']);
                    $cpmsCodigo = $firstSolicitud['cpms_codigo'] ?? null;
                }

                $query = DB::connection('sqlsrv_sigh')->table('Servicios as s')
                ->join('Especialidades as e', 's.IdEspecialidad', '=', 'e.IdEspecialidad')
                ->where('s.codigoServicioSuSalud', $upssCodigo)
                    ->select('s.Nombre as especialidades', 'e.Nombre as servicios')
                    ->first();

                $establecimientoQuery = DB::connection('sqlsrv_sigh')->table('Establecimientos')
                ->where('Codigo', $ipressCodigo)
                    ->select('nombre')
                    ->first();

                // $factQuery = DB::connection('sqlsrv_sigh')->table('FactCatalogoServicios')
                //     ->where('Codigo', $cpmsCodigo)
                //     ->select('Nombre')
                //     ->first();
                if (isset($item['solicitudes']) && is_array($item['solicitudes'])) {
                    // Itera sobre cada solicitud en el array
                    $item['solicitudes'] = array_map(function ($solicitud) {
                        $cpmsCodigo = $solicitud['cpms_codigo'] ?? null;
            
                        // Si `cpms_codigo` está definido, realiza la consulta
                        if ($cpmsCodigo) {
                            $factQuery = DB::connection('sqlsrv_sigh')->table('FactCatalogoServicios')
                                ->where('Codigo', $cpmsCodigo)
                                ->select('Nombre')
                                ->first();
            
                            if ($factQuery) {
                                $solicitud['nombre_fact'] = $factQuery->Nombre;
                            } else {
                                $solicitud['nombre_fact'] = 'No disponible'; // Si no se encuentra el dato
                            }
                        } else {
                            $solicitud['nombre_fact'] = 'No disponible'; // Si 'cpms_codigo' no está presente
                        }
            
                        return $solicitud;
                    }, $item['solicitudes']); // Aplica la transformación a cada solicitud
                } else {
                    $item['solicitudes'] = []; // Asegura que 'solicitudes' sea un array
                }
                //punto carga
                if (isset($item['solicitudes']) && is_array($item['solicitudes'])) {
                    // Itera sobre cada solicitud en el array
                    $item['solicitudes'] = array_map(function ($solicitud) {
                        $cpmsCodigo = $solicitud['cpms_codigo'] ?? null;
            
                        // Si `cpms_codigo` está definido, realiza la consulta
                        if ($cpmsCodigo) {
                            $pcQuery = DB::connection('sqlsrv_sigh')->table('RecetaCabecera as rc')
                            ->join('FactPuntosCarga as fc', 'fc.IdPuntoCarga', '=', 'rc.IdPuntoCarga')
                                ->where('rc.idReceta', $cpmsCodigo)
                                ->select('fc.Descripcion')
                                ->first();
            
                            if ($pcQuery) {
                                $solicitud['nombre_puntocarga'] = $pcQuery->Descripcion;
                            } else {
                                $solicitud['nombre_puntocarga'] = 'No disponible'; // Si no se encuentra el dato
                            }
                        } else {
                            $solicitud['nombre_puntocarga'] = 'No disponible'; // Si 'cpms_codigo' no está presente
                        }
            
                        return $solicitud;
                    }, $item['solicitudes']); // Aplica la transformación a cada solicitud
                } else {
                    $item['solicitudes'] = []; // Asegura que 'solicitudes' sea un array
                }
                
                

                if ($query) {
                    $item['servicios'] = $query->servicios;
                } else {
                    $item['servicios'] = 'No disponible'; // Si no se encuentra la especialidad
                }

                if ($establecimientoQuery) {
                    $item['nombre_establecimiento'] = $establecimientoQuery->nombre;
                } else {
                    $item['nombre_establecimiento'] = 'No disponible'; // Si no se encuentra el establecimiento
                }

                // if ($factQuery) {
                //     $item['nombre_fact'] = $factQuery->Nombre;
                // } else {
                //     $item['nombre_fact'] = 'No disponible'; // Si no se encuentra el establecimiento
                // }

                return $item;
            }, $data['data']); // Aplica la transformación a cada item de la respuesta
        //    dd($data);
            return response()->json([
                'message' => 'Solicitud generada',
                'data' => $data['data'] ?? null // Ajusta según la estructura de la respuesta
            ]);
        } else {
            // Maneja cualquier error de la respuesta
            return response()->json(['error' => 'Fallo el envío o guardado de solicitud'], 401);
        }
    }




}
