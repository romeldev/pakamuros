<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;
use Modules\Common\Models\DepartamentoHospital;
use Modules\Common\Http\Requests\DepartamentoHospitalRequest;
use Modules\Common\Http\Resources\DepartamentoHospitalResource;


class DepartamentoHospitalController extends Controller
{

            public function index(Request $request)
            {
                $data = DepartamentoHospital::query()
                ->when($request->Nombre, function ($query, $value) {
                    return $query->where('Nombre', 'like', "%$value%");
                })
                ->orderBy('IdDepartamento', 'desc')
                ->paginate($request->itemsPerPage?? 10);

            return DepartamentoHospitalResource::collection($data);
            }

            public function store(DepartamentoHospitalRequest $request)
            {
                DB::connection('sigh')->beginTransaction();

                try {
                    // Crear el nuevo registro con el ID especificado manualmente
                    $departamentos = DepartamentoHospital::create($request->only('IdDepartamento', 'Nombre'));

                    DB::connection('sigh')->commit();
                    return new DepartamentoHospitalResource($departamentos);
                } catch (\Exception $e) {
                    DB::connection('sigh')->rollBack();
                    return response()->json($e->getMessage(), 500);
                }
            }

            public function update(DepartamentoHospitalRequest $request, DepartamentoHospital $departamentos)
            {
                DB::connection('sigh')->beginTransaction();
                try{
                    $departamentos->saveData($request);
                    DB::connection('sigh')->commit();
                    return new DepartamentoHospitalResource($departamentos);
                }catch(\Exception $e){
                    DB::connection('sigh')->rollBack();
                    return response()->json($e->getMessage(),500);
                }
            }


            public function show(DepartamentoHospital $departamentos)
            {
                return new DepartamentoHospitalResource($departamentos);
            }


            public function destroy($id)
            {
                DB::connection('sigh')->beginTransaction();
                try {
                    $departamentos = DepartamentoHospital::findOrFail($id);
                    // return response()->json(['deleted' => $deleted]);
                    $departamentos->delete();
                    DB::connection('sigh')->commit();
                    return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
                } catch (\Exception $e) {
                    // Revierte la transacción en caso de error
                    DB::connection('sigh')->rollBack();

                    return response()->json(['error' => $e->getMessage()], 500);
                }
            }
}
