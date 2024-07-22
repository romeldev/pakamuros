<?php

namespace Modules\Common\Http\Controllers;

use App\Classes\MIGRATIONS;
use App\Exports\ExportExcel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\Seguridad\EmpleadoRequest;
use Modules\Common\Http\Resources\Seguridad\EmpleadoResource;
use Modules\Common\Http\Resources\Seguridad\EmpleadoShowResource;
use Modules\Common\Models\Empleado;
use App\Services\JReport;
use App\Services\Reniec;
use App\SIGH\Models\Maestra\DocIdentidad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;


class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $data = Empleado::query()
            ->with(['TipoEmpleado', 'CondicionEmpleado', 'TipoDocumento'])
            ->when($request->SoloMedicos==1, function($q) use($request){
                $q->has('Medico');
            })
            ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($q) use($request){
                $q->where('DNI', $request->BuscarTexto);
            })
            ->when($request->BuscarPor=='Apellidos' && $request->BuscarTexto, function($q) use($request){
                $search = str_replace(' ', '', $request->BuscarTexto);
                $q->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno) like '%$search%'");
            })
            ->when($request->BuscarPor=='Nombres' && $request->BuscarTexto, function($q) use($request){
                $search = str_replace(' ', '', $request->BuscarTexto);
                $q->where("Nombres", "like", "%$search%");
            })
            ->where('IdEmpleado','<>',738)
            ->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('Nombres')
            ->paginate($request->itemsPerPage?? 10);

        return EmpleadoResource::collection($data);
    }

    public function store(EmpleadoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $empleado = (new Empleado())->saveData($request);
            // return new EmpleadoResource($empleado);
            DB::connection('sigh')->commit();
            return new EmpleadoResource($empleado);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(EmpleadoRequest $request, Empleado $empleado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $empleado->saveData($request);
            // return new EmpleadoResource($empleado);
            DB::connection('sigh')->commit();
            return new EmpleadoResource($empleado);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Empleado $empleado)
    {
        return new EmpleadoShowResource($empleado);
    }

    public function destroy(Request $request, Empleado $empleado)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $empleado->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function consultaIdentidad(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NroDocumento' => [
                'required','digits_between:8,12',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('IdTipoDocumento') == DocIdentidad::DNI && strlen($value) != 8) {
                        $fail('Cantidad de caracteres debe ser 8');
                    }
                },
            ],
            'IdTipoDocumento' => 'required|in:1,2',
        ]);

        if($validator->fails()) return response()->json($validator->errors(), 422);

        if($request->IdTipoDocumento == DocIdentidad::DNI) { //consulta reniec
            $result = Reniec::consulta($request->NroDocumento);
    
            if($result['success'] == true){
                $data = $result['data'];
                $data = [
                    'IdTipoDocumento' => (int) $request->IdTipoDocumento,
                    'NroDocumento' => $data['numero_dni'],
                    'ApellidoPaterno' => $data['apellido_paterno'],
                    'ApellidoMaterno' => $data['apellido_materno'],
                    'Nombres' => $data['nombres'],
                    'IdTipoSexo' => $data['sexo']? (int) $data['sexo'] : null,
                    'FechaNacimiento' => Carbon::createFromFormat('d/m/Y', $data['fecha_naci'])->format('Y-m-d'),
                    'Imagen' => $data['imagen'],
                    'Firma' => $data['firma'],
                ];
    
                return response()->json([
                    'success' => true,
                    'data' => $data,
                ]);
            }else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ]);
            }
        }

        if($request->IdTipoDocumento == DocIdentidad::CARNET_EXT) {
            return MIGRATIONS::consultaCarnetExt($request->NroDocumento);
        }

        return response()->json([
            'success' => false,
            'message' => 'Servicio de consulta no disponible',
        ]);
    }

    public function reporteGeneral(Request $request)
    {
        $empleados = Empleado::with([
            'TipoDocumento',
            'CondicionEmpleado',
            'TipoEmpleado',
            'Medico',
        ])
        ->orderBy('ApellidoPaterno')
        ->orderBy('ApellidoMaterno')
        ->orderBy('Nombres')
        ->get();

        $view =  view('common::reports.excel.empleados', compact('empleados'));
        // return $view;

        $title = 'Empleados '. now()->format('d-m-Y His').'.xlsx';

        return (new ExportExcel($view) )->download($title);


        // $input = "C:\Users\ADMINISTRADOR\Documents\ROMEL\IReport\Empleados.jasper";
        // $output =  "C:\Users\ADMINISTRADOR\Documents\ROMEL\IReport\Empleados";
        $input =  base_path('Modules\Common\Resources\views\reports\jasper\Empleados.jasper');
        // $output =  base_path('Modules\Common\Resources\views\reports\jasper\Empleados');
        $params = [
            'LOGO_HOSPITAL' => public_path('img/logo/logo.png'),
        ];
        $options = [
            'format' => ['pdf'],
            'locale' => 'en',
            'params' => $params,
            'db_connection' => JReport::conn('sigh'),
        ];
        $report = new JReport();
        $report->setInput($input);
        $report->setOptions($options);
        $file = $report->make();
        return JReport::response($file.'.pdf', 'Empleados', true);
    }

    public function buscarDatos(Request $request)
    {
        if($request->IdTipoDocumento == DocIdentidad::DNI){
            $res = Reniec::search($request->NroDocumento);
            
            if($res['status']==true){
                $data = $res['data'];
                $fechaNacimiento = $data['FechaNaci']? Carbon::createFromFormat('d/m/Y', $data['FechaNaci'])->format('Y-m-d') : null;
                return response()->json(['data' => [
                    'status' => true,
                    'data' => [
                        'NroDocumento' => $data['NroDocumento'],
                        'ApellidoMaterno' => $data['ApellidoMaterno'],
                        'ApellidoPaterno' => $data['ApellidoPaterno'],
                        'Nombres' => $data['Nombres'],
                        'FechaNacimiento' => $fechaNacimiento,
                        'Imagen' => $data['Imagen'],
                    ]
                ]]);

            }else {
                return response()->json(['data' => [
                    'status' => false,
                    'message' => $res['message'],
                ]]);
            }
        }
    }
}
