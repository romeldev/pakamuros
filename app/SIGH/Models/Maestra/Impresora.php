<?php

namespace App\SIGH\Models\Maestra;

use App\Models\Auditoria;
use App\Models\ModelBase;
use App\User;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Http;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Impresora extends ModelBase
{

    protected $table = 'Impresoras';
    public $timestamps = false;
    protected $primaryKey = 'IdImpresora';

    const CONN_TYPE_NETWORK = 1;

    const CONN_TYPE_WINDOWS = 2;

    const CONN_TYPE_FILE = 3;

    const noscale = 'noscale';
    const fit = 'fit';
    const shrink = 'shrink';

    protected $fillable = [
        'Nombre',
        'Conexion',
        'TipoConexion',
        'Ancho',
        'Puntos',
        'UsuarioRegistroId',
        'UsuarioActualizoId',
    ];

    protected $casts = [
        'Puntos' => 'integer',
    ];

    public function registro()
    {
        return $this->belongsTo(User::class, 'UsuarioRegistroId')->withDefault();
    }

    public function actualizo()
    {
        return $this->belongsTo(User::class, 'UsuarioActualizoId')->withDefault();
    }


    public static function printMany($files)
    {
        $client = new Client();
        $headers = [
            'User-Agent' => getUserAgent(),
            'Content-Type' => 'application/json'
        ];

        $body['files'] = $files;
        $body['authorization'] = auth()->check() ? auth()->user()->api_token : null;
        $body = json_encode($body);

        $request = new Request('POST', config('printserver.url') . '/print/many', $headers, $body);
        $res = $client->sendAsync($request)->wait();

        $statusCode = $res->getStatusCode(); // Obtiene el código de estado HTTP
        $responseBody = (string) $res->getBody(); // Obtiene el cuerpo de la respuesta

        if ($statusCode == 200) {
            return [
                'state' => true,
                'data' => json_decode($responseBody),
            ];
        } else {
            return [
                'state' => false,
                'message' => "Error estatus: {$statusCode}",
            ];
        }
    }

    public function send($url)
    {
        $body = [
            "printer_name" => $this->Conexion,
            "url" => $url,
            // "print_settings" => "noscale",
            // "print_settings" => self::fit,
            "print_settings" =>  ['check-printer', 'scale=shrink'],
            'authorization' => auth()->check() ? auth()->user()->api_token : null,
        ];

        // dd('body', $body, env('PRINT_SERVER_URL'));
        $UserId = auth()->check() ? auth()->user()->IdEmpleado : 0;
        Auditoria::registrar($UserId, 'Impresora', 'Impresion', 0, $this->Nombre);
        $res = Http::withHeaders([
            'User-Agent' => getUserAgent(),
        ])
            ->post(config('printserver.url') . '/print', $body);

        if ($res->ok() && $res->status() == 200) {
            $body = $res->json();

            if ($body['success']) {
                return true;
            } else {
                throw new \Exception($body['error'], 1);
            }
        } else {
            //dd($res->json(), env('PRINT_SERVER_URL'));
            return false;
        }
    }

    public static function connector($printName)
    {
        $impresora = Impresora::firstWhere('Nombre', $printName);
        return $impresora->connector;
    }

    public function getConnectorAttribute()
    {
        // $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://192.168.81.37/epsondev");
        $connector = null;
        if ($this->TipoConexion == self::CONN_TYPE_NETWORK) {
            $meta = explode(':', $this->Conexion);
            $ip = isset($meta[0]) ? trim($meta[0]) : null;
            $port = isset($meta[1]) ? trim($meta[1]) : null;
            $connector = new NetworkPrintConnector($ip, $port);
        } else if ($this->TipoConexion == self::CONN_TYPE_WINDOWS) {
            $connector = new WindowsPrintConnector($this->Conexion);
        } else if ($this->TipoConexion == self::CONN_TYPE_FILE) {
            $connector = new FilePrintConnector($this->Conexion);
        }
        return $connector;
    }

    public static function fetch()
    {
        $res = Http::get(config('printserver.url') . '/print/list');
        if ($res->ok() && $res->status() == 200) {
            return  $res->json();
        } else {
            throw new \Exception($res->json());
        }
    }

    public static function connections()
    {
        $res = Http::get(config('printserver.url') . '/print/list');

        if ($res->ok() && $res->status() == 200) {
            return $res->json();
        } else {
            throw new \Exception("Error status: {$res->status()}");
        }
    }

    public static function reconnect($data)
    {
        $data['password'] = env('WIN_PRINTER_SRV_PASSWORD');
        $data['user'] = env('WIN_PRINTER_SRV_USER');
        $body = [
            'printers' => collect($data['printers'])->map(function ($printer) {
                return $printer['name'];
            })->toArray(),
            'credentials' => $data,
        ];
        unset($body['credentials']['printers']);
        $res = Http::post(config('printserver.url') . '/print/reconnect', $body);
        if ($res->ok() && $res->status() == 200) {
            return $res->json();
        } else {
            $msg =  $res->json();
            $msg = is_array($msg) ? (isset($msg['message']) ? $msg['message'] : json_encode($msg)) : $msg;
            throw new \Exception($msg);
        }
    }

    public static function sharedByHost($data)
    {
        $data['password'] = env('WIN_PRINTER_SRV_PASSWORD');
        $data['user'] = env('WIN_PRINTER_SRV_USER');
        // dd($data);
        $res = Http::post(config('printserver.url') . '/print/shared-by-host', $data);
        if ($res->ok() && $res->status() == 200) {
            $records = $res->json();
            return collect($records)->map(function ($record) {
                return [
                    'name' => $record,
                ];
            });
        } else {
            $msg =  $res->json();
            $msg = is_array($msg) ? (isset($msg['message']) ? $msg['message'] : json_encode($msg)) : $msg;
            throw new \Exception($msg);
        }
    }
}
