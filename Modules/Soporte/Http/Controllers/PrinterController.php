<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\TicketGenerator;
use App\SIGH\Models\Maestra\Impresora;
use App\User;
use Illuminate\Http\Request;
use Modules\Soporte\Http\Requests\PrinterReconnectRequest;
use Modules\Soporte\Http\Requests\PrinterRequest;
use Modules\Soporte\Http\Requests\SendPrintRequest;
use Modules\Soporte\Http\Resources\PrinterListResources;

class PrinterController extends Controller
{
    public function print(Request $request)
    {
        $reportes = collect($request->Reportes)->map(function ($x) {
            $x['url'] = url($x['url']);
            return $x;
        });

        $tickets = $reportes->where('format', 'TICKET');
        $oficios = $reportes->where('format', 'OFICIO');

        $files = [];

        if ($tickets->count()) {
            $printer = Impresora::find($request->IdPrinterTicket);
            foreach ($tickets as $ticket) {
                $copies = 'copies=' . ($ticket['copies'] ?? 1);
                $files[] = [
                    'url' => $ticket['url'],
                    'printer_name' => $printer->Conexion,
                    'print_settings' =>  ['check-printer', 'scale=shrink', $copies],
                ];
            }
        }

        if ($oficios->count()) {
            $printer = Impresora::find($request->IdPrinterOficio);
            foreach ($oficios as $oficio) {
                $copies = 'copies=' . ($oficio['copies'] ?? 1);
                $files[] = [
                    'url' => $oficio['url'],
                    'printer_name' => $printer->Conexion,
                    'print_settings' =>  ['check-printer', 'scale=shrink', $copies],
                ];
            }
        }

        $data = Impresora::printMany($files);

        return response()->json($data);
    }

    public function print0(Request $request)
    {
        $reportes = collect($request->Reportes)->map(function ($x) {
            $x['url'] = url($x['url']);
            return $x;
        });

        $tickets = $reportes->where('format', 'TICKET');
        $oficios = $reportes->where('format', 'OFICIO');

        // dd($tickets, $oficios);

        if ($tickets->count()) {
            $printer = Impresora::find($request->IdPrinterTicket);
            $urls = $tickets->pluck('url')->values()->toArray();
            $data['tickets'] = $printer->send($urls);
        }

        if ($oficios->count()) {
            $printer = Impresora::find($request->IdPrinterOficio);
            $urls = $oficios->pluck('url')->values()->toArray();
            $data['oficios'] = $printer->send($urls);
        }

        return response()->json(['data' => $data]);
    }

    public function printers()
    {
        $data = Impresora::all()->map(function ($printer) {
            return [
                'IdImpresora' => $printer->IdImpresora,
                'Nombre' => $printer->Nombre,
                'Conexion' => $printer->Conexion,
                'Online' => false,
                'OnlineStatus' => 'offline',
            ];
        });
        return response()->json($data);
    }

    public function connections()
    {
        $data = Impresora::connections();

        return response()->json($data);
    }

    public function form()
    {
        $data['printers'] = Impresora::fetch();
        return response()->json($data);
    }

    public function index(Request $request)
    {
        $query = Impresora::with(['registro', 'actualizo'])->OrderBy("Nombre");
        isset($request->nombre) && $query->where('Nombre', 'like', "%$request->nombre%");
        isset($request->conexion) && $query->where('Conexion', 'like', "%$request->conexion%");
        $records = $query->get();
        $online_data = Impresora::fetch();
        $online_data = collect($online_data);
        foreach ($records as &$printer) {
            $printer->online = false;
            $printer->online_status = 'offline';
            $printer_online = $online_data->first(function ($item) use ($printer) {
                return strcasecmp($item['name'], strtoupper($printer->Conexion)) === 0;
            });
            if ($printer_online) {
                $printer->online = $printer_online['status'] == 0;
                $printer->online_status = $printer_online['status_text'];
                $printer->driver = $printer_online['driver'];
                $printer->shared = $printer_online['shared'];
                $printer->port = $printer_online['port'];
            }
        }
        isset($request->status) && $records = $records->where('online', $request->status == 1);
        isset($request->driver) && $records = $records->where('driver', $request->driver);
        isset($request->shared) && $records = $records->where('shared', $request->shared);
        isset($request->port) && $records = $records->where('port', $request->port);
        $records = PrinterListResources::collection($records)->resolve();
        // dd($records);
        $paginated = paginate($records, $request->per_page ?? 10, $request->page ?? 1);
        return response()->json($paginated);
    }

    public function store(PrinterRequest $request)
    {
        $request->merge(['UsuarioRegistroId' => auth()->id()]);
        $data = $request->all();
        $record = Impresora::create($data);
        auditStore($record, 'REGISTRO');
        return response()->json($record);
    }

    public function update(PrinterRequest $request, Impresora $printer)
    {
        $request->merge(['UsuarioActualizoId' => auth()->id()]);
        $data = $request->all();
        $printer->update($data);
        auditStore($printer, 'ACTUALIZO');
        return response()->json($printer);
    }

    public function destroy(Impresora $printer)
    {
        $printer->delete();
        return response()->json('Ok');
    }

    public function sendToPrint(SendPrintRequest $request)
    {
        $data = $request->all();
        $responses = [];

        foreach ($data['items'] as $item) {
            $printer = Impresora::find($item['printer']);
            $responses[] = $printer->send($item['content']);
        }

        return response()->json(['data' => $responses]);
    }

    public function test(Impresora $printer)
    {
        $session = auth()->user()->session_id;
        $url = url("soporte/printers/ticket-test?session=$session");
        $data = $printer->send([$url]);
        return response()->json($data);
    }

    public function ticketTest(Request $request)
    {

        $user = User::where('session_id', $request->session)->first();
        $view = view('soporte::tickets.test', compact('user'))->render();

        if ($request->format == 'html') {
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);
    }

    public function reconnect(PrinterReconnectRequest $request)
    {
        auditStore('Impresoras', 'Reconectar', 0, $request->conexion);
        $resp = Impresora::reconnect($request->all());
        return response()->json($resp);
    }

    public function fetchSharedByHost(PrinterReconnectRequest $request)
    {
        $data = $request->all();
        unset($data['password']);
        unset($data['printers']);
        auditStore('Impresoras', 'SharedByHost', 0, json_encode($data));
        $resp = Impresora::sharedByHost($request->all());
        return response()->json($resp);
    }
}
