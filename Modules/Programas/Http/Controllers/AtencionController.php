<?php

namespace Modules\Programas\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\Rol;
use Modules\Programas\Http\Resources\AtencionShowResource;
use Modules\Programas\Http\Resources\AtencionResource;

class AtencionController extends Controller
{
    public function index(Request $request)
    {

        $empleado = Empleado::find(auth()->id());

        $isAdmin = $empleado->roles()->where('Roles.IdRol', Rol::ADMIN)->count();

        $IdMedico = $empleado->Medico->IdMedico?? 0;


        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioIngreso',
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'Estado',
            'AtencionCe',
            'MedicoIngreso.Empleado',
        ])
        ->where('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA])
        ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        $query->when($request->IdServicio, function($query) use($request){
            return $query->where('IdServicioIngreso', $request->IdServicio);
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


        if(!$isAdmin) {
            $query->where('IdMedicoIngreso', $IdMedico);
        }

        $sort = $request->Orden? strtolower($request->Orden): 'desc';

        $data = $query
        ->orderBy('FechaIngreso', $sort)
        ->orderBy('HoraIngreso', $sort)
        ->paginate($request->itemsPerPage?? 10);

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        $atencion->load([
            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'SolicitudesProcedimientos.Producto',
            'SolicitudesProcedimientos.Diagnostico',

            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
        ]);

        return new AtencionShowResource($atencion);
    }
}
