<?php

namespace Modules\BancoSangre\Http\Controllers;

use App\Classes\RENIEC;
use App\Models\Admision\Departamento;
use App\Models\Admision\Distrito;
use App\Models\Admision\Etnia;
use App\Models\Admision\Pais;
use App\Models\Admision\Provincia;
use App\Models\Admision\TipoDocIdentidad;
use Illuminate\Routing\Controller;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\TipoSexo;
use Illuminate\Http\Request;
use Modules\BancoSangre\Http\Resources\PostulanteRENIECResource;
use Modules\BancoSangre\Http\Resources\PostulanteShowResource;
use Modules\BancoSangre\Models\AccesoVenoso;
use Modules\BancoSangre\Models\Calificacion;
use Modules\BancoSangre\Models\Especialista;
use Modules\BancoSangre\Models\EstadoExamenFisico;
use Modules\BancoSangre\Models\Fenotipo;
use Modules\BancoSangre\Models\GrupoSanguineo;
use Modules\BancoSangre\Models\Permanencia;
use Modules\BancoSangre\Models\Postulante;
use Modules\BancoSangre\Models\Preguntavf;
use Modules\BancoSangre\Models\TiposDonante;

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

    private function getPermanencias(Request $request)
    {
        $meta['permanencias'] = Permanencia::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDDonacion(Request $request)
    {
        $meta['etnias'] = Etnia::DisplaySelect();
        $meta['estados_civil'] = TipoEstadoCivil::DisplaySelect();
        $meta['sexos'] = TipoSexo::DisplaySelect();
        $meta['ocupaciones'] = TipoOcupacion::DisplaySelect();
        $meta['permanencias'] = Permanencia::DisplaySelect();
        $meta['paises'] = Pais::DisplaySelect();
        $meta['departamentos'] = Departamento::DisplaySelect();
        $meta['provincias'] = [];
        $meta['distritos'] = [];
        $meta['centrosPoblados'] = [];
        $meta['tipos_doc'] = TipoDocIdentidad::whereIn('IdDocIdentidad', [1, 2, 3, 4, 11])->DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDExamenFisico()
    {
        $meta['accesos_venosos'] = AccesoVenoso::DisplaySelect();
        $meta['especialistas'] = Especialista::DisplaySelect();
        $meta['estados_examen'] = EstadoExamenFisico::DisplaySelect();

        return response()->json($meta);
    }

    private function getMetaCRUDExamenPreDon()
    {
        $meta['accesos_venosos'] = AccesoVenoso::DisplaySelect();
        $meta['especialistas'] = Especialista::DisplaySelect();
        $meta['fenotipos'] = Fenotipo::DisplaySelect();
        $meta['grupos_saguineos'] = GrupoSanguineo::DisplaySelect();

        return response()->json($meta);
    }

    private function getMetaCRUDProtocoloSeleccion()
    {
        $meta['preguntas'] = Preguntavf::where('catalogo_id', 1)->orderby('orden_pregunta')->get();
        $meta['preguntas']->append('respuesta');
        $meta['preguntas']->append('respuestasRePregunta');
        $meta['vacunas'] = FactCatalogoBienesInsumos::select('Denominacion')
            ->where('Denominacion', 'like', 'VACUNA%')
            ->groupBy('Denominacion')->pluck('Denominacion');

        return response()->json($meta);
    }

    private function getMetaCRUDCuestEntrev()
    {
        $meta['preguntas'] = Preguntavf::where('catalogo_id', 2)->get();
        $meta['preguntas']->append('respuesta');
        $meta['preguntas']->append('respuestasRePregunta');
        /*$meta['vacunas'] = FactCatalogoBienesInsumos::select('Denominacion')
        ->where('Denominacion', 'like', 'VACUNA%')
        ->groupBy('Denominacion')->pluck('Denominacion');*/

        return response()->json($meta);
    }

    private function getMetaCRUDPrecalificacion()
    {
        $meta['precalificaciones'] = Calificacion::DisplaySelect();
        $meta['permanencias'] = Permanencia::where("id", "!=", 4)->DisplaySelect();

        return response()->json($meta);
    }

    public function postulanteByNroDoc(Request $request)
    {
        $postulante = [];
        $nroDoc = $request->nroDoc;
        $tipoDoc = $request->tipoDoc;
        $postulante = Postulante::with('solicitudes')->where('NroDocumento', $nroDoc)
            ->where('IdDocIdentidad', $tipoDoc)
            ->first();

        if (!$postulante && $tipoDoc == 1) {
            $postulante = RENIEC::searchDNI($nroDoc);
            return response()->json(PostulanteRENIECResource::make($postulante));
        }

        if (!$postulante) return response()->json('No se encontró el postulante', 500);
        return response()->json(PostulanteShowResource::make($postulante));
    }

    public function getMetaSeleccion()
    {
        $meta['tipos_donante'] = TiposDonante::DisplaySelect();
        return $meta;
    }
}
