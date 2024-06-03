<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Estancia;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Enfermeria\Models\NotaEnfermeria;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\Enfermeria\Http\Requests\SignoVitalRequest;
use Modules\Enfermeria\Http\Resources\SignoVitalResource;
use Modules\Enfermeria\Http\Requests\NotaEnfermeriaRequest;
use Modules\Enfermeria\Http\Resources\NotaEnfermeriaResource;

class NotaEnfermeriaController extends Controller
{
//     public function index(Request $request)
//     {
//         $validator = Validator::make($request->all(), [
//             'IdAtencion' => 'required|integer',
             
//         ]);
//         if ($validator->fails()) return response()->json($validator->errors(), 422);

//         $data = SignoVital::where('IdAtencion', $request->IdAtencion)
//             ->with(['Usuario', 'Evolucion'])
//             ->orderBy('Fecha', 'desc')
//             ->get();

//        return SignoVitalResource::collection($data);
//    }

// public function index(Request $request)
// {
//     // Validar el campo IdAtencion en la solicitud
//     $validator = Validator::make($request->all(), [
//         'IdAtencion' => 'required|integer',
//     ]);

//     // Si la validación falla, devolver los errores
//     if ($validator->fails()) {
//         return response()->json($validator->errors(), 422);
//     }

//     // Realizar la consulta a la base de datos para obtener los registros de SignoVital
//     // Incluir los datos relacionados de Estancia (AtencionesEstanciaHospitalaria)
//     $data = SignoVital::where('IdAtencion', $request->IdAtencion)
//         ->with(['estancia' => function($query) {
//             $query->select('IdAtencion', 'IdServicio', 'Secuencia');
//         }])
//         ->select('IdAtencion', 'IdSignoVital')
//         ->get();

//     // Devolver los datos en una respuesta JSON
//     return NotaEnfermeriaResource::collection($data);
// }
public function index(Request $request)
{
    // Validar el campo IdAtencion en la solicitud
    $validator = Validator::make($request->all(), [
        'IdAtencion' => 'required|integer',
    ]);

    // Si la validación falla, devolver los errores
    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    // Realizar la consulta a la base de datos para obtener los registros de EnfNotas
    $data = NotaEnfermeria::where('IdAtencion', $request->IdAtencion)
        ->get();

    // Devolver los datos en una respuesta JSON
    // return response()->json($data);
    return NotaEnfermeriaResource::collection($data);
}
    public function store(NotaEnfermeriaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $notaEnfermeria = (new NotaEnfermeria())->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new NotaEnfermeriaResource($notaEnfermeria);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SignoVital $signoVital)
    {
        return new SignoVitalResource($signoVital);
    }

    public function update(SignoVitalRequest $request, SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new SignoVitalResource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $signoVital->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
