<?php

namespace Modules\Programacion\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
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

class ProgramacionMedicaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        
        $query = ProgramacionMedica::query()         
            ->with([
                'Servicios.Especialidades',
                'Servicios.Especialidades.Ups',
                'Servicios.Especialidades.DepartamentoHospital'
            ]);

        if ($request->has('IdPeriodoProgramacion')) {
            $query->where('IdPeriodoProgramacion', $request->IdPeriodoProgramacion);
        }

        if ($request->has('IdEspecialidad')) {
            $query->where('IdEspecialidad', $request->IdEspecialidad);
        }

        if ($request->has('IdMedico')) {
            $query->where('IdMedico', $request->IdMedico);
        }

        $records = $query->select('ProgramacionMedica.*')->get();   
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
                $a=Auditoria::Agregar(auth()->id(), Auditoria::AGREGAR, $programacion->IdProgramacion, $programacion->getTable(), deviceName(), '' );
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
    public function update(/*ProgramacionMedicaUpdateRequest*/ ProgramacionMedicaRequest  $request, ProgramacionMedica $programacionMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {  
                $fechas = $request->Fechas;               
                $fecha = $fechas[0];
                $programacionMedica->saveData($request, $fecha); 
                $a=Auditoria::Agregar(auth()->id(), Auditoria::MODIFICAR, $programacionMedica->IdProgramacion, $programacionMedica->getTable(), deviceName(), '' );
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
                //dd($request->all());                
                $programacionMedicaAnterior=ProgramacionMedica::find($request->IdProgramacion); 
                $programacionMedica->saveData($request, $fecha); 
                $citas=$programacionMedicaAnterior->Citas;                
                foreach ($citas as $cita) { 
                    $diferenciaHorasInicio = Carbon::parse($cita->HoraInicio)->diffInMinutes($programacionMedicaAnterior->HoraInicio); 
                    $diferenciaHorasFin = Carbon::parse($cita->HoraFin)->diffInMinutes($programacionMedicaAnterior->HoraInicio);  
                    $cita->update([
                        'Fecha'=>Carbon::parse($fecha)->format('d-m-Y'),
                        'IdMedico'=>$request->IdMedico,
                        'IdServicio'=>$request->IdServicio,
                        'HoraInicio'=>Carbon::parse($request->HoraInicio)->addMinutes($diferenciaHorasInicio)->format('H:i'),
                        'HoraFin'=>Carbon::parse($request->HoraInicio)->addMinutes($diferenciaHorasFin)->format('H:i'),
                    ]);
                    $atencion = $cita->atencion;
                    if ($atencion) {                       
                        $atencion->update([
                            'FechaIngreso' => Carbon::parse($fecha)->format('d-m-Y'),
                            'HoraIngreso'=>$cita->HoraInicio,
                            'IdMedicoIngreso'=>$request->IdMedico,
                            'IdServicioIngreso'=>$request->IdServicio,                            
                            // 
                        ]);
                        $atencion->solicitudHistoria()->update([
                            'FechaRequerida'=>Carbon::parse($fecha)->format('d-m-Y'),
                            'HoraRequerida'=>$cita->HoraInicio,
                            'Observacion'=>'CITA CE: Ubicar historia clinica - Fecha: '.Carbon::parse($fecha)->format('d/m/Y').' ( '.$cita->HoraInicio.' - '.$cita->HoraFin.')',
                            //.$fecha->format('d/m/Y').' ('.$cita->HoraInicio.' - '.$cita->HoraFin.')'
                        ]);
                    }
                } 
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
            $a=Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $programacionMedica->IdProgramacion, $programacionMedica->getTable(), deviceName(), '' );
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
