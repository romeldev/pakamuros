<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\SIGH\Models\Common\Atencion as AtencionCommon;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\PacienteParentesco;
use App\SIGH\Models\Common\PacienteVinculoRol;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Http\Resources\AtencionShowResource;
use Modules\ArchivoClinico\Models\Archivero;
use Modules\ArchivoClinico\Models\CitaAsignada;
use Modules\ArchivoClinico\Models\Colordigito;
use Modules\ArchivoClinico\Models\EstadoBusquedaHC;
use Modules\ArchivoClinico\Models\Gestion;
use Modules\ArchivoClinico\Models\MotivoHCNoUbicada;
use Modules\ArchivoClinico\Models\MotivoMovimientoHistoria;
use Modules\Common\Models\Parametro;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Hospitalizacion\Entities\TipoServicio;
use Modules\Programacion\Models\Consultorio;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getCRUDArchivero()
    {
        $meta['usuarios'] = User::Activo()->DisplaySelect();
        $meta['digitos'] = Colordigito::displaySelect();

        return response()->json($meta);
    }

    private function getMotivosHCNoEncontrada()
    {
        $meta['motivos'] = MotivoHCNoUbicada::DisplaySelect();

        return response()->json($meta);
    }

    private function getMetaCitaAsignadaList()
    {
        $archiveros = Archivero::get();
        $userIdS = $archiveros->pluck('empleado_id');
        $meta['digitos'] = Colordigito::displaySelect();
        $meta['estados'] = EstadoBusquedaHC::displaySelect();
        $meta['archiveros'] = User::Activo()->whereIn('IdEmpleado', $userIdS)->DisplaySelect();
        $meta['turnos'] = [
            ['value' => 'M', 'text' => 'Mañana', 'hora' => '14:00'],
            ['value' => 'T', 'text' => 'Tarde', 'hora' => '13:00']
        ];
        //DIGITOS ASIGNADOS
        $userId = auth()->user()->IdEmpleado;
        $archivero = Archivero::with('digitos_asignados')->where('empleado_id', $userId)->first();
        if ($archivero) {
            $meta['digitos_asignados'] = $archivero->digitos_asignados->pluck('id');
        }
        //GESTION ABIERTA
        $meta['gestion'] = Gestion::where('empleado_id', $userId)->aperturado()->first();
        return response()->json($meta);
    }

    public function getGestionArchivos()
    {
        $userId = auth()->user()->IdEmpleado;
        $gestion = Gestion::where('empleado_id', $userId)->aperturado()->first();
        if (!$gestion) {
            throw new \Exception("No tiene gestion aperturada", 1);
        }
        return response()->json($gestion);
    }

    public function abrir_gestion()
    {
        $userId = auth()->user()->IdEmpleado;
        $gestion = Gestion::where('empleado_id', $userId)->aperturado()->first();
        if ($gestion) {
            throw new \Exception("Ya tiene gestion aperturada, actualiza la pagina", 1);
        }
        $archivero = Archivero::where('empleado_id', $userId)->first();
        if (!$archivero) {
            throw new \Exception("No tiene rol de archivero", 1);
        }

        $data = [
            'fecha_apertura' => now(),
            'estado' => 'A',
            'empleado_id' => $userId,
        ];

        $record = Gestion::create($data);
        return response()->json($record, 201);
    }

    public function cerrar_gestion()
    {
        $user_id = auth()->user()->IdEmpleado;
        $gestion = Gestion::where('empleado_id', $user_id)->aperturado()->first();
        if (!$gestion) {
            throw new \Exception("No tiene gestion aperturada", 1);
        }
        $archivero = Archivero::where('empleado_id', $user_id)->first();
        $gestion->fecha_cierre = now();
        $gestion->estado = 'C';
        $gestion->docs_procesados = $archivero->citas_asignadas()->count();
        $gestion->save();
        return response()->json('Ok', 200);
    }

    public function atencion(AtencionCommon $atencion)
    {
        $atencion->load([
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.OrdenLab',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'atencionInterconsultas',
        ]);
        auditSIGH($atencion, 'C');
        return new AtencionShowResource($atencion);
    }

    public function getMetaMovimientoHCForm()
    {
        $meta['motivoMovimiento']       = MotivoMovimientoHistoria::displaySelect();
        $meta['servicios']               = Consultorio::where('idEstado', 1)->displaySelect();
        $meta['empleado']               = [
            [
                'value' => auth()->user()->IdEmpleado,
                'text' => auth()->user()->ApellidoPaterno . ' ' . auth()->user()->ApellidoMaterno . ' ' . auth()->user()->Nombres,
            ]
        ];

        $meta['idArchivoClinico']         = Parametro::where('Tipo', 'ID')
            ->where('Codigo', 'ARCHIVO_CLINICO')
            ->select('ValorInt')
            ->first();

        return response()->json($meta);
    }

    public function getMetaArchiveroHCForm()
    {
        $meta['servicioOptions']               = Consultorio::where('idEstado', 1)->displaySelect();
        $meta['tipoServicioOptions']           = TipoServicio::displaySelect();
        return response()->json($meta);
    }

    public function crudRepoInfResultados()
    {
        $meta['puntosCarga'] = PuntoCarga::where('ShowInRepoInf', 1)->get();
        return response()->json($meta);
    }

    public function findServiciosByPtoCarga($request)
    {
        $meta['servicios'] = \App\SIGH\Models\Facturacion\CatalogoServicio::whereHas('puntosCarga', function ($q) use ($request) {
            $q->where('FactPuntosCarga.IdPuntoCarga', $request->IdPuntoCarga);
        })
        ->where('idEstado',1)
        ->get(['IdProducto', 'Nombre']);
        return response()->json($meta);
    }

    public function getMetaPacienteVinculoForm(){
        $data['vinculoRoles'] = PacienteVinculoRol::where('Activo',true)
                                ->DisplaySelect();
        $data['parentescos'] = PacienteParentesco::where('Activo', true)
                                ->DisplaySelect();
        return response()->json($data);
    }
}
