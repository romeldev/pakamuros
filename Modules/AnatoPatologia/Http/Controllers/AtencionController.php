<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AnatoPatologia\Http\Resources\AtencionShowResource;
use Modules\AnatoPatologia\Http\Resources\AtencionResource;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            // 'ServicioEgreso',
            // 'Paciente.TipoNumeracion',
            // 'Estancias.Servicio',
            // 'Cuenta.Estado',
            // 'Cuenta.UsuarioCrea',

        ])
        // ->whereHas('FuenteFinanciamiento', function ($query) {
        //     $query->where('IdFuenteFinanciamiento', 1); // Filtra las atenciones con FuenteFinanciamiento = 1
        // })
        ->whereHas('cuenta', function ($query) {
            $query->whereHas('estado', function ($query) {
                $query->where('IdEstado', '<>', 9);
            });
        })
        // ->where(function ($query) {
        //     $query->whereHas('recetas', function ($query) {
        //         $query->where('IdPuntoCarga', 3); // Filtra recetas con IdPuntoCarga = 3
        //     })
        //     ->orWhereHas('servicioIngreso', function ($query) {
        //         $query->where('IdServicio', 324); // Filtra atenciones con IdServicioIngreso = 324
        //     });
        // })
        ->where(function ($query) {
            $query->whereHas('solicitudesAnato') // 🔥 Si tiene solicitudes asociadas
                  ->orWhereHas('servicioIngreso', function ($q) {
                      $q->where('IdServicio', 324); // 🔥 O si su servicio ingreso es 324
                  });
        })
        // ->where(function ($query) {
        //     $query->whereHas('recetas', function ($query) {
        //         $query->where('IdPuntoCarga', 3);
        //     }, '>=', 2); // ✅ Filtra atenciones con 2 o más recetas con IdPuntoCarga = 3
            // ->orWhereHas('servicioIngreso', function ($query) {
            //     $query->where('IdServicio', 324);
            // });
        // })
        // ->whereHas('recetas', function ($query) {
        //     $query->where('IdPuntoCarga', 3); // Filtra solo las Atenciones con IdPuntoCarga = 3
        // })
        ->when($request->IdTipoServicio, function($query) use($request) {
            $query->where('IdTipoServicio', $request->IdTipoServicio);
        }, function($query){
            $query->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION, TipoServicio::CONSULTA_EXTERNA]);
        })
        //->where('IdTipoServicio', [2, 4]) //emergencia
        ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });
        // $query->when($request->SoloSinEgreso==='1', function($q) {
        //     $q->where('FechaEgreso');
        // });

        $query->when($request->SoloSinEgreso === '1', function ($q) {
            $q->whereNull('FechaEgreso');
        })
        ->when($request->SoloSinEgreso === '0', function ($q) {
            $q->whereNotNull('FechaEgreso');
        });

        $query->when($request->IdServicio, function($query) use($request){
            return $query->where('IdServicioEgreso', $request->IdServicio);
        });

        $query->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request){
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='NroHistoriaClinica' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        $data = $query
        // ->join('Pacientes', 'Atenciones.IdPaciente', '=', 'Pacientes.IdPaciente') // Únete a la tabla Pacientes
        // ->select('Atenciones.*', 'Pacientes.FechaNacimiento') // Selecciona las columnas necesarias
        // ->orderBy('Pacientes.FechaNacimiento', 'desc')
        ->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        // $atencion->load([
        //     'Estancias',
        //     'Estancias.Servicio',
        //     'Estancias.Diagnostico',
        //     'Estancias.MedicoRecibe.Empleado',
        //     'Estancias.MedicoEnvia.Empleado',
        //     'Estancias.Cama',
        //     'Estancias.Cama.ServicioPropietario',
        //     'Estancias.Cama.ServicioUbicacionActual',
        //     'Estancias.Cama.TipoCama',
        //     'Estancias.Cama.EstadoCama',

        //     'AtencionDiagnosticos',
        //     'AtencionDiagnosticos.Diagnostico',
        //     'AtencionDiagnosticos.SubClasificacionDx',
        //     'AtencionDiagnosticos.OrdenDx',

        //     'Evoluciones.Medico.Empleado',
        // ]);
        return new AtencionShowResource($atencion);
    }

}
