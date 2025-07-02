<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Http\Resources\SeguimientoAtencionResource;
use Modules\ArchivoClinico\Http\Resources\SeguimientoPacienteResource;

class SeguimientoController extends Controller
{   

    public function listHistoriaClinica(Request $request){

        $atenciones = Atencion::with(['TipoServicio',
                                        'ServicioIngreso.Especialidad',
                                        'MedicoIngreso.Empleado',
                                        'AtencionCe',
                                        'CondicionAlta',
                                        'AtencionDiagnosticosIngreso.Diagnostico',
                                        'AtencionDiagnosticosIngreso.SubClasificacionDx',
                                        'AtencionDiagnosticosEgreso.Diagnostico',
                                        'AtencionDiagnosticosEgreso.SubClasificacionDx',
                                        'Evoluciones.Servicio',
                                        'Evoluciones.EvolucionDiagnosticos.Diagnostico',
                                        'Evoluciones.EvolucionDiagnosticos.SubClasificacionDx'
                                    ])
                            ->where('IdPaciente',$request->IdPaciente)
                            ->where('idEstadoAtencion','<>',EstadoAtencion::ANULADO)
                            // ->whereDate('FechaIngreso', '<=', now()->format('Y-m-d')) // 2025-03-24
                            ->orderBy('FechaIngreso','desc')
                            ->orderBy('HoraIngreso','desc')
                            ->paginate($request->itemsPerPage?? 10);
        return SeguimientoAtencionResource::collection($atenciones);
        
    }

    public function getPaciente(Request $request){

        $data = Paciente::with(['datosAdicionales','tipoNumeracion'])
                                ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->where('NroDocumento', $request->BuscarTexto);
                                })
                                ->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->where('NroHistoriaClinica', $request->BuscarTexto);
                                })
                                ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
                                    $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                                    return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
                                })
                                /*->when($request->PacienteId, function($q, $value){
                                    $q->where('IdPaciente', $value);
                                })
                                ->when($request->NroHistoria, function($q, $value){
                                    $q->where('NroDocumento', $value);
                                })
                                ->when($request->NroArchivo, function($q, $value){
                                    $q->where('NroHistoriaClinica', $value);
                                })*/
                                ->whereIn('IdTipoNumeracion',[1,2,3])
                                ->first();

        return $data ? SeguimientoPacienteResource::make($data) : null;
    }
    
}
