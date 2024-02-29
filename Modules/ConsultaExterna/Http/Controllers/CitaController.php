<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Cita;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\CitaRequest;
use Modules\ConsultaExterna\Http\Resources\CitaResource;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Resources\BuscarCitaResource;
use Modules\ConsultaExterna\Http\Resources\CitaShowResource;

class CitaController extends Controller
{
    public function store(CitaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita = (new Cita())->saveData($request);
            // return new CitaShowResource($cita);
            DB::connection('sigh')->commit();
            return new CitaShowResource($cita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Cita $cita)
    {
        return new CitaShowResource($cita);
    }

    public function update(CitaRequest $request, Cita $cita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cita->saveData($request);
            // return new CitaResource($cita);
            DB::connection('sigh')->commit();
            return new CitaResource($cita);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Cita $cita)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $cita->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscar(Request $request)
    {
        $data = Cita::where('IdProgramacion', $request->IdProgramacion)
            ->with(['Paciente', 'Atencion.TipoFinanciamiento', 'Atencion.Cuenta' => function ($query) {
                $query->with(['UsuarioCrea']);
            }])
            ->orderBy('HoraInicio', 'ASC')
            ->get();


        return BuscarCitaResource::collection($data);
    }

    public function buscarCuposOcupados(Request $request){
        $data = DB::connection('sigh')
                    ->table('CuposTemp')
                    ->where('IdProgramacion',$request->IdProgramacion)
                    ->get();
        return response()->json(['data' => $data]);
    }
}
