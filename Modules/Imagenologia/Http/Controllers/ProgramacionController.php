<?php

namespace Modules\Imagenologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Modules\Imagenologia\Http\Resources\AtencionResource;
use Modules\Imagenologia\Http\Resources\AtencionShowResource;

class ProgramacionController extends Controller
{
    public function index(Request $request)
    {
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
            'Firma',
            'DatosAdicionales.RecibirPacienteRefcon',
            'HisAtencion.Estado',
        ])
            ->whereHas('servicioIngreso', function ($query) {
                return $query->where('codigoServicioRenaes', '080000');
            });

        $query->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->where('IdServicioIngreso', $request->IdServicio);
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        $sort = $request->Orden ? strtolower($request->Orden) : 'desc';

        $data = $query
            ->orderBy('FechaIngreso', $sort)
            ->orderBy('HoraIngreso', $sort)
            ->paginate($request->itemsPerPage ?? 10);


        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        $atencion->load([
            // Relaciones directas
            'Cuenta.Estado',
            'TipoServicio',
            'origen',
            'ServicioIngreso.PuntoCarga',
            'ServicioIngreso',
            'ServicioIngreso.CodigoPrestacional',
            'ServicioIngreso.Especialidad',
            'MedicoIngreso.Empleado',
            'Paciente.CentroPobladoDomicilio',
            'Paciente.CentroPobladoNacimiento',
            'Paciente.CentroPobladoProcedencia',
            'Paciente.Sexo',
            'Paciente.Procedencia',
            'Paciente.GradoInstruccion',
            'Paciente.EstadoCivil',
            'Paciente.DocIdentidad',
            'Paciente.ocupacion',
            'Paciente.tipoNumeracion',
            'Paciente.PaisDomicilio',
            'Paciente.PaisProcedencia',
            'Paciente.PaisNacimiento',
            'Paciente.DistritoProcedencia',
            'Paciente.DistritoDomicilio',
            'Paciente.DistritoNacimiento',
            'Paciente.Etnia',
            'Paciente.Idioma',
            'Paciente.condicionMaterna',
            'DatosAdicionales.EstablecimientoOrigen',
            'DatosAdicionales.TipoReferenciaOrigen',
            'DatosAdicionales.SisFiliacion',
            'SisFua',
            'Fua.Estado',
            'ReporteHistoriaCe',
            'HisAtencion.Estado',
            'Referencia.Estado',
            'Contrareferencia.Estado',

            // Estancias y subrelaciones
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            // Diagnósticos
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',
            'AtencionDiagnosticos.HisLab',
            'AtencionDiagnosticos.HisLab2',
            'AtencionDiagnosticos.HisLab3',

            // Recetas Farmacológicas
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Via',
            'RecetasFarm.Detalles.FrecuenciaModel',
            'RecetasFarm.Detalles.diagnostico',

            // Recetas Servicios
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.OrdenLab',
            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.diagnostico',

            // Procedimientos solicitados
            'SolicitudesProcedimientos.Producto',
            'SolicitudesProcedimientos.Diagnostico',

            // Procedimientos ejecutados
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'Procedimientos.SubClasificacionDx',
            'Procedimientos.HisLab',
            'Procedimientos.HisLab2',
            'Procedimientos.HisLab3',

            // Interconsultas
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'solicitudesEspecialidades.especialidad',
            'solicitudesEspecialidades.estadoItem',
            'solicitudesEspecialidades.diagnostico',

            // Terapias
            'OrdenesTerapias.Terapia',
            'OrdenesTerapias.Procedimientos',

            // Evaluación Odontológica
            'ultimaOdontoEvaluacion.condicionesDientes.diente',
            'ultimaOdontoEvaluacion.condicionesDientes.condicion',
            'ultimaOdontoEvaluacion.condicionesDientes.seccion',
            'ultimaOdontoEvaluacion.indiceHigieneOral.plantilla',
            'ultimaOdontoEvaluacion.atencion',

            // Archivos
            'files.grupo',

            // Actividades HIS
            'OtrasActividades.Producto',
            'OtrasActividades.SubClasificacionDx',
            'OtrasActividades.HisLab',
            'OtrasActividades.HisLab2',
            'OtrasActividades.HisLab3',

            // Emergencia
            'AtencionEmergencia.CausaExternaMorbilidad',
            'AtencionEmergencia',

            // Triaje
            'atencionCe',
        ]);

        return new AtencionShowResource($atencion);
    }
}
