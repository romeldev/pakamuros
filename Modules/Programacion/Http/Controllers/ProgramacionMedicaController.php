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
        $query = ProgramacionMedica::query()
            ->join('Servicios', 'Servicios.IdServicio', '=', 'ProgramacionMedica.IdServicio')
            ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
            ->join('Ups', 'Ups.IdUps', '=', 'Especialidades.IdUps')
            ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
            ->with([
                'Servicios.Especialidades',
                'Servicios.Especialidades.Ups',
                'Servicios.Especialidades.DepartamentoHospital'
            ]);

        if ($request->has('IdPeriodo')) {
            $query->where('ProgramacionAsistencial.IdPeriodo', $request->IdPeriodo);
        }

        if ($request->has('IdEspecialidad')) {
            $query->where('Especialidades.IdEspecialidad', $request->IdEspecialidad);
        }
        $records = $query->get();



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

        DB::connection('sigh')->beginTransaction();
        try {

            // Validar que el servicio no esté ocupado en la fecha y hora proporcionadas
            if  (!$this->validarDisponibilidad($request->Fecha, $request->HoraInicio, $request->HoraFin, $request->IdServicio))
                 {
                    $programacion = (new  ProgramacionMedica())->saveData($request);
                    //return new TurnoResource($turno);
                    // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");
                    DB::connection('sigh')->commit();
                    return new ProgramacionMedicaResource($programacion);
                 }  else{
                    return response()->json(['duplicado' => 'duplicado']);
                 }
            


        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    private function validarDisponibilidad($fecha, $horaInicio, $horaFin, $idServcio)
    {
        // Lógica de validación para verificar la disponibilidad en la base de datos
        $encontrado =false;
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?",[$fechaFormateada])
            ->where('IdServicio', $idServcio)
             ->where(function ($query) use ($horaInicio, $horaFin) {
                 $query->whereBetween('HoraInicio', [$horaInicio, $horaFin])
                     ->orWhereBetween('HoraFin', [$horaInicio, $horaFin]);
             })
            ->first();        
           if ($programacionExistente) {
            $encontrado =true;
            //throw ValidationException::withMessages(['Fecha y hora ocupadas para este servicio.']);
            
        }
        return $encontrado;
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
    public function update(Request $request, ProgramacionMedica $programacionMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Validar que el servicio no esté ocupado en la fecha y hora proporcionadas
            $this->validarDisponibilidad($request->Fecha, $request->HoraInicio, $request->HoraFin, $request->IdServicio);
            $programacionMedica->saveData($request);

            // return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sigh')->commit();
            return new ProgramacionMedicaResource($programacionMedica);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(ProgramacionMedica $programacionMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            $deleted = $programacionMedica->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
