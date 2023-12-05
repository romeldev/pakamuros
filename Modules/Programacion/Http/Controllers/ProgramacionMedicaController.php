<?php

namespace Modules\Programacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programacion\Http\Resources\ProgramacionMedicaResource;
use Modules\Programacion\Models\ProgramacionMedica;

class ProgramacionMedicaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        /*$query = ProgramacionAsistencial::query()
             ->with([
                 'Consultorio.Servicio',
                 'Consultorio.Servicio.Ups.UpsPlantilla',
                 'Consultorio.Servicio.Ups',
                 'Consultorio.Servicio.Ups.Departamento'
            ]);

            if ($request->has('IdPeriodo')) {
                $query->where('IdPeriodo', $request->IdPeriodo);
            }

            if ($request->has('Consultorio.Servicio.IdServicio')) {
                $query->where('Consultorio.Servicio.IdServicio', $request->IdServicio);
            }   */

///  FALTA MODIFICAR LA LOGICA EN EL CAMBIO DE BASE DE DATOS

            $query = ProgramacionMedica::query()
            ->join('Consultorio', 'Consultorio.IdConsultorio', '=', 'ProgramacionAsistencial.IdConsultorio')
            ->join('Servicio', 'Servicio.IdServicio', '=', 'Consultorio.IdServicio')
            ->join('Ups', 'Ups.IdUps', '=', 'Servicio.IdUps')
            ->join('UpsPlantilla', 'UpsPlantilla.IdUpsPlantilla', '=', 'Ups.IdUpsPlantilla')
            ->join('Departamento', 'Departamento.IdDepartamento', '=', 'Ups.IdDepartamento')
            ->with([
                'Consultorio.Servicio',
                'Consultorio.Servicio.Ups.UpsPlantilla',
                'Consultorio.Servicio.Ups',
                'Consultorio.Servicio.Ups.Departamento'
            ]);



    
        if ($request->has('IdPeriodo')) {
            $query->where('ProgramacionAsistencial.IdPeriodo', $request->IdPeriodo);
        }
    
        if ($request->has('IdServicio')) {
            $query->where('Servicio.IdServicio', $request->IdServicio);
        }
        $records=$query->get();



        return ProgramacionMedicaResource::collection($records);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('programacion::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        
        DB::connection('sis_rrhh')->beginTransaction();
        try{
            $turno= (new  ProgramacionMedica())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sis_rrhh')->commit();
            return new ProgramacionMedicaResource($turno);
        }catch(\Exception $e){
            DB::connection('sis_rrhh')->rollBack();
            return response()->json($e->getMessage(),500);
        }

    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('programacion::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('programacion::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
