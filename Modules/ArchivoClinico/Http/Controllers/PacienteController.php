<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\ArchiveroHcResource;
use Modules\ArchivoClinico\Http\Resources\ArchiveroServicioResource;
use Modules\ArchivoClinico\Models\ArchiveroServicio;
use Modules\Programacion\Models\Consultorio;

class PacienteController extends Controller
{
    public function index(Request $request)
    {   
        $data = [];
        return PacienteResource::collection($data);
    }

    public function create()
    {
        return view('archivoclinico::create');
    }

    public function store(Request $paciente)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            
            DB::connection('sigh')->commit();
            return  response()->json($result);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
    }
    
    public function show($id)
    {
        return view('archivoclinico::show');
    }

    public function edit($id)
    {
        return view('archivoclinico::edit');
    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy(Paciente $paciente)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function hojaFiliacion(Paciente $paciente)
    {   
        $atencion = $paciente->atenciones()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereYear('FechaIngreso', date('Y'))
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->first();

        // sino tiene ningua atencion en el año actual obtener la ultima pasada
        if(!$atencion){
            $atencion = $paciente->atenciones()
                ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
                ->orderBy('FechaIngreso', 'desc')
                ->orderBy('HoraIngreso', 'desc')
                ->first();
        }

        $fuenteFinanciamiento = $atencion? $atencion->FuenteFinanciamiento: null;
        $filiacion = null;
        if($fuenteFinanciamiento && $fuenteFinanciamiento->IdFuenteFinanciamiento==FuenteFinanciamiento::SIS){
            $filiacion = $atencion->DatosAdicionales->SisFiliacion;
        }

        $view = view('archivoclinico::reports.hoja-filiacion', compact(['paciente', 'fuenteFinanciamiento', 'filiacion', 'atencion']))->render();

        if(request()->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->loadHTML($view);
        return $pdf->inline("REFERENCIA.pdf");
    }
}
