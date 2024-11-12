<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;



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
                'sol_tiempo' => '10'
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
        // Recupera el token desde el cuerpo de la solicitud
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
           
                 'solicitud_id'=> $idsolicitud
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
        // dd($response);
   

        // Verifica si la solicitud fue exitosa
        if ($httpCode == 200) {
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
