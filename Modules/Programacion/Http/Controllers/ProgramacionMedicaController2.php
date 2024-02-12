<?php

namespace Modules\Programacion\Http\Controllers;

use App\SIGH\Models\Common\Cita;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Modules\Programacion\Http\Requests\ProgramacionMedicaRequest;
use Modules\Programacion\Http\Requests\ProgramacionMedicaUpdateRequest;
use Modules\Programacion\Http\Requests\ReprogramacionMedicaRequest;
use Modules\Programacion\Http\Resources\ProgramacionMedicaResource;
use Modules\Programacion\Models\ProgramacionMedica;

class ProgramacionMedicaController2 extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        
        $query = ProgramacionMedica::query()
            // ->join('Servicios', 'Servicios.IdServicio', '=', 'ProgramacionMedica.IdServicio')
            // ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
            // ->join('Ups', 'Ups.IdUps', '=', 'Especialidades.IdUps')
            // ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
            ->with([
                'Servicios.Especialidades',
                'Servicios.Especialidades.Ups',
                'Servicios.Especialidades.DepartamentoHospital'
            ]);

        if ($request->has('IdPeriodoProgramacion')) {
            $query->where('ProgramacionMedica.IdPeriodoProgramacion', $request->IdPeriodoProgramacion);
        }

        if ($request->has('IdEspecialidad')) {
            $query->where('Especialidades.IdEspecialidad', $request->IdEspecialidad);
        }
        $records = $query->select('ProgramacionMedica.*')->get();

       // dd($query->toSql());
        //return $records;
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


    public function store(ProgramacionMedicaRequest $request)
    {        
        DB::connection('sigh')->beginTransaction();
        try {       
            $fechas = $request->Fechas;
            $count = count($fechas);           
            for ($i=0; $i<$count;$i++) {
                $fecha = $fechas[$i];
                $programacion = (new  ProgramacionMedica())->saveData($request, $fecha);
            }
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");
            DB::connection('sigh')->commit();
            return new ProgramacionMedicaResource($programacion);

        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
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
    public function update(ProgramacionMedicaUpdateRequest $request, ProgramacionMedica $programacionMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {  
                $fechas = $request->Fechas;               
                $fecha = $fechas[0];
                $programacionMedica->saveData($request, $fecha); 
           
                // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
                DB::connection('sigh')->commit();
                return new ProgramacionMedicaResource($programacionMedica);                
            // Validar que el servicio no esté ocupado en la fecha y hora proporcionadas            

        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reprogramar(ReprogramacionMedicaRequest $request, ProgramacionMedica $programacionMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {  
                $fechas = $request->Fechas;               
                $fecha = $fechas[0];//  
                dd($request->all());
                $programacionMedica->saveData($request, $fecha); 
                $programacionMedica=ProgramacionMedica::find($request->IdProgramacion);                

                $citas= Cita::where('IdProgramacion',$request->IdProgramacion)->get();
                
                foreach ($citas as $cita) {                   
                    $atencion = $cita->atencion();
                    if ($atencion) {                       
                        $atencion->update([
                            'FechaIngreso' => Carbon::parse($fecha)->format('d-m-Y'),
                            'HoraIngreso'=>$cita->HoraInicio,
                            'IdMedicoIngreso'=>$request->IdMedico,
                            // 
                        ]);
                    }
                } 
                $programacionMedica->Citas()->update([                    
                    'Fecha'=>Carbon::parse($fecha)->format('d-m-Y'),
                    'IdMedico'=>$request->IdMedico,
                ]);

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

    private function consultorioOcupado($fecha, $horaInicio, $horaFin, $idServcio)
    {
        // Lógica de validación para verificar la disponibilidad en la base de datos
        $encontrado = false;
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdServicio', $idServcio)
            ->where(function ($query) use ($horaInicio, $horaFin) {
                $query->whereBetween('HoraInicio', [
                    date_format(now()->setTimeFromTimeString($horaInicio), 'H:i'),
                    date_format(now()->setTimeFromTimeString($horaFin), 'H:i')
                ])->orWhereBetween('HoraFin', [
                    date_format(now()->setTimeFromTimeString($horaInicio), 'H:i'),
                    date_format(now()->setTimeFromTimeString($horaFin), 'H:i')
                ]);
            })
            ->first();
        if ($programacionExistente) {
            $encontrado = true;
        }
        return $encontrado;
    }

    private function medicoOcupado($fecha, $horaInicio, $horaFin, $idMedico)
    {
        // Lógica de validación para verificar la disponibilidad en la base de datos
        $encontrado = false;
        $fechaFormateada = date('Y-m-d', strtotime($fecha));
        $programacionExistente = ProgramacionMedica::whereRaw("CONVERT(date,[Fecha])=?", [$fechaFormateada])
            ->where('IdMedico', $idMedico)
            ->where(function ($query) use ($horaInicio, $horaFin) {
                $query->whereBetween('HoraInicio', [
                    date_format(now()->setTimeFromTimeString($horaInicio), 'H:i'),
                    date_format(now()->setTimeFromTimeString($horaFin), 'H:i')
                ])->orWhereBetween('HoraFin', [
                    date_format(now()->setTimeFromTimeString($horaInicio), 'H:i'),
                    date_format(now()->setTimeFromTimeString($horaFin), 'H:i')
                ]);
            })
            ->first();
        if ($programacionExistente) {
            $encontrado = true;
        }
        return $encontrado;
    }
}
