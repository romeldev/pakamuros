<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Http\Resources\MovimientoHCResource;
use Modules\ArchivoClinico\Models\MovimientoHistoria;

class MovimientoHCController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {   
        //MovimientoHistoriaClinica::with(['paciente', 'origen', 'destino', 'motivo', 'empleadoArchivo'])->orderByDesc('FechaMovimiento');
        //$range = ($request->desde && $request->hasta) ? true : false;
        
        
        $data = MovimientoHistoria::with(['paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroHistoriaClinica', 
                                            'origen:IdServicio,Nombre', 
                                            'destino:IdServicio,Nombre', 
                                            'motivo', 
                                            'empleadoArchivo'])
                                            ->when($request->nroHistoria, function($q, $value){
                                                $q->whereHas('paciente', function ($q) use ($value) {
                                                    $q->where('NroHistoriaClinica','=', $value);
                                                });
                                            })
                                            ->when($request->apellidoPaterno, function($q, $value){
                                                $q->whereHas('paciente', function ($q) use ($value) {
                                                    $q->where('ApellidoPaterno','like', "$value%");
                                                });
                                            })
                                            ->when($request->apellidoMaterno, function($q, $value){
                                                $q->whereHas('paciente', function ($q) use ($value) {
                                                    $q->where('ApellidoMaterno','like', "$value%");
                                                });
                                            })
                                            ->when($request->primerNombre, function($q, $value){
                                                $q->whereHas('paciente', function ($q) use ($value) {
                                                    $q->where('PrimerNombre','like', "$$value%");
                                                });
                                            })
                                            ->when(($request->desde && $request->hasta), function($q) use ($request) {
                                                $q->whereDate('FechaMovimiento', '>=', $request->desde)
                                                ->whereDate('FechaMovimiento', '<=', $request->hasta);
                                            })

                                            ->orderByDesc('FechaMovimiento')->paginate();
                                       

        return MovimientoHCResource::collection($data);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('archivoclinico::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('archivoclinico::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('archivoclinico::edit');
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
