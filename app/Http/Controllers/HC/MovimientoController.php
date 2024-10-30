<?php

namespace App\Http\Controllers\HC;

use App\Exports\HC\MovExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\HC\MovResource;
use App\Models\Auditoria;
use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use App\Models\Servicio;
use App\Models\TipoServicio;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function records(Request $request)
    {
        

        $records = $this->getRecords($request->all());
         
        return MovResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {

        $meta['departamentos'] = TipoServicio::DisplaySelect();
        // $meta['empleados'] = User::CanBarItem(['MovimientoHistoria'])
        //     ->DisplaySelect();
        $meta['empleados'] = User::where('esActivo', 1) // Solo empleados activos
        ->CanBarItem(['MovimientoHistoria'])
        ->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        set_time_limit(0);
        $resources = ['records' => []]; 
        // $resources['records'] = MovResource::collection($this->getRecords($request->all())->get()->chunk(100))->toArray($request);
 
        $this->getRecords($request->all())->chunk(100, function ($records) use (&$resources, $request) {
            // Convierte cada lote de registros en una colección de recursos y los añade al array
            $chunkData = MovResource::collection($records)->toArray($request);
            $resources['records'] = array_merge($resources['records'], $chunkData);
        });
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'HC', 'GENERAR_EXCEL_MOV', '');


        return (new MovExport())->resources($resources)->download('Movimientos de Historia Clinica' . Carbon::now() . '.xlsx');
    }

  

    public function movimientosVencidos(Request $request)
    {
        $resources = $this->getRecords($request->all())->get()->transform(function ($item) {
            $tipoServ = $item->destino->tipoServicio;
            return [
                'NroHc' => $item->paciente->NroHistoriaClinica,
                'tipo'   => $tipoServ->Abreviatura,
                'horas'  => $item->destino->tipoServicio->Abreviatura,
                'showAlert' => $item->funShowAlert($tipoServ),
            ];
        });
        $resources = collect($resources)->where('showAlert', true);
        $resources = $resources->groupBy('tipo');
        $resources = $resources->map(function ($item) {
            return [
                'tipo' => $item[0]['tipo'] ?? '',
                'cantidad' => count($item)
            ];
        });
        return response()->json(array_values($resources->toArray()));
    }
    private function getRecords_old(array $request)
    {
  

        $nroHc = isset($request['nroHistoria']) ? explode(",", $request['nroHistoria']) : null;
        $observaciones = $request['observaciones'];
        $sinRetorno = $request['sinRetorno'];
        $vencidos = $request['vencidos'];
        $apePaterno = $request['apePaterno'];
        $apeMaterno = $request['apeMaterno'];
        $departamentoId = $request['departamentoId'];
        $request['time_end'] = '23:59:59';
        $empleadosId = json_decode($request['empleadosId']);
        $ServDestId = json_decode($request['ServDestId']);
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;

   

        $query = MovimientoHistoriaClinica::with(['paciente', 'origen', 'destino', 'motivo', 'empleadoArchivo'])->orderByDesc('FechaMovimiento');
        if ($request['nroHistoria']) {
            $query = $query->whereHas('paciente', function ($q) use ($nroHc) {
                $q->whereIn('NroHistoriaClinica', $nroHc);
            });
        }
        if ($apePaterno) {
            $query = $query->whereHas('paciente', function ($q) use ($apePaterno) {
                $q->where('ApellidoPaterno', 'like', "$apePaterno%");
            });
        }
        if ($apeMaterno) {
            $query = $query->whereHas('paciente', function ($q) use ($apeMaterno) {
                $q->where('ApellidoMaterno', 'like', "$apeMaterno%");
            });
        }
        if ($request['empleadosId']) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }
        if ($departamentoId) {
            $query = $query->whereHas('destino', function ($q) use ($departamentoId) {
                $q->where('IdTipoServicio', '=', "$departamentoId");
            });
        }
        if ($request['ServDestId']) {
            $query = $query->whereIn('IdServicioDestino', $ServDestId);
        }
        if ($observaciones) {
            $query = $query->where('Observacion', 'like', $observaciones);
        }

        if ($sinRetorno == 'true' || $vencidos == 'true') {
            $query = $query->join(DB::raw('SIGH.dbo.HGJ_VIEW_MOVIMIENTOS_HC_SIN_RETORNO AS mov'), 'IdMovimiento', '=', 'mov.IdMov');
        }
        if ($vencidos == 'true') {
            $query = $query->where('mov.vencido', true);
        }

        if ($request['todos'] != 'true') {
            $query = $query->whereRaw("FechaMovimiento BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        }

        $perPage = 10; // Puedes ajustar el número de registros por página según sea necesario
        return $query->paginate($perPage);

        // return $query;
    }

    public function getRecords(array $request)
    {
        $nroHc = isset($request['nroHistoria']) && !empty($request['nroHistoria']) ? explode(",", $request['nroHistoria']) : null;
        $IdAtencion = $request['IdAtencion'];
        
        $observaciones = $request['observaciones'];
        $sinRetorno = $request['sinRetorno'];
        $vencidos = $request['vencidos'];
        $apePaterno = $request['apePaterno'];
        $apeMaterno = $request['apeMaterno'];
        $departamentoId = $request['departamentoId'];
        $request['time_end'] = '23:59:59';
        $empleadosId = !empty($request['empleadosId']) ? json_decode($request['empleadosId']) : [];
        $ServDestId = !empty($request['ServDestId']) ? json_decode($request['ServDestId']) : [];
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        
        $query = MovimientoHistoriaClinica::with(['paciente', 'origen', 'destino', 'motivo', 'empleadoArchivo','atencion'])
            ->orderByDesc('FechaMovimiento');

       
        
            $query->when($request['BuscarPor'] == 'NroCuenta' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->whereHas('atencion', function($query) use ($request) {
                    $query->where('IdCuentaAtencion', $request['BuscarTexto']);
                });
            });
            
            // $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function($query) use ($request) {
            //     $query->whereHas('paciente', function($query) use ($request) {
            //         $query->where('NroHistoriaClinica', $request['BuscarTexto']);
            //     });
            // });
            $query->when($request['BuscarPor'] == 'NumeroHistoria' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->whereHas('Atencion.Paciente', function($query) use ($request) {
                    $query->where('NroDocumento', $request['BuscarTexto']);
                });
            });

            $query->when($request['BuscarPor'] == 'NumeroArchivo' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $query->whereHas('atencion.paciente', function($query) use ($request) {
                    $query->where('NroHistoriaClinica', $request['BuscarTexto']);
                });
            });
            
            $query->when($request['BuscarPor'] == 'ApellidosNombres' && !empty($request['BuscarTexto']), function($query) use ($request) {
                $name = str_replace(' ', '', trim($request['BuscarTexto']));
                $query->whereHas('atencion.paciente', function($query) use ($name) {
                    $query->whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'");
                });
            });
        // if (!empty($nroHc)) {
        //     $query = $query->whereHas('paciente', function ($q) use ($nroHc) {
        //         $q->whereIn('NroHistoriaClinica', $nroHc);
        //     });
        // }

       

    
        if (!empty($IdAtencion)) {
            $query = $query->where('IdAtencion', $IdAtencion);
        }
            
        if (!empty($nroHc)) {
            $query = $query->whereHas('paciente', function ($q) use ($nroHc) {
                $q->whereIn('NroHistoriaClinica', $nroHc);
            });
        }
    
        if (!empty($apePaterno)) {
            $query = $query->whereHas('paciente', function ($q) use ($apePaterno) {
                $q->where('ApellidoPaterno', 'like', "$apePaterno%");
            });
        }
    
        if (!empty($apeMaterno)) {
            $query = $query->whereHas('paciente', function ($q) use ($apeMaterno) {
                $q->where('ApellidoMaterno', 'like', "$apeMaterno%");
            });
        }
    
        if (!empty($empleadosId)) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }
    
        if (!empty($departamentoId)) {
            $query = $query->whereHas('destino', function ($q) use ($departamentoId) {
                $q->where('IdTipoServicio', '=', "$departamentoId");
            });
        }
    
        if (!empty($ServDestId)) {
            $query = $query->whereIn('IdServicioDestino', $ServDestId);
        }
    
        // if (!empty($observaciones)) {
        //     $query = $query->where('Observacion', 'like', $observaciones);
        // }
        if (!empty($observaciones)) {
            $query = $query->where('Observacion', 'like', '%'.$observaciones.'%');
        }
    
        if ($sinRetorno == 'true' || $vencidos == 'true') {
            $query = $query->join(DB::raw('SIGH.dbo.HGJ_VIEW_MOVIMIENTOS_HC_SIN_RETORNO AS mov'), 'IdMovimiento', '=', 'mov.IdMov');
        }
    
        if ($vencidos == 'true') {
            $query = $query->where('mov.vencido', true);
        }
    
        if ($request['todos'] != 'true') {
            $query = $query->whereRaw("FechaMovimiento BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        }
    
        return $query;
    }


}


