<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\EvolucionDiagnostico;
use App\SIGH\Models\Common\FactCatalogoServiciosHosp;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\AnatoPatologia\Models\Anormalidades;
use Modules\AnatoPatologia\Models\CambiosCelulares;
use Modules\AnatoPatologia\Models\MetodoEvaluacion;
use Modules\AnatoPatologia\Models\Organismos;
use Modules\AnatoPatologia\Models\OrigenMuestra;
use Modules\AnatoPatologia\Models\TipoBiopsiaPieza;
use Modules\AnatoPatologia\Models\TipoExamen;
use Modules\AnatoPatologia\Models\TipoSolicitud;
use Modules\Common\Models\FactCatalogoServiciosPtos;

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
    public function getMetaTipoSolicitudesForm(Request $request)
    {
        $data['tipoSolicitudes'] = TipoSolicitud::DisplaySelect();
        return response()->json($data);
    }
    private function getDiagnosticosList($idAtencion)
    {
        // 1. Diagnósticos de AtencionDiagnostico
        $atencion = AtencionDiagnostico::where('IdAtencion', $idAtencion)
            ->with('diagnostico') // asegúrate de que tenga esta relación
            ->get()
            ->map(function ($item) {
                return [
                    'value' => $item->IdDiagnostico,
                    'text' => ($item->diagnostico->CodigoCIE10 ?? '') . ' - ' . ($item->diagnostico->Descripcion ?? 'Sin descripción'),
                    'source' => 'Atención',
                ];
            });
    
        // 2. Diagnósticos desde Evolucion -> EvolucionDiagnostico
        $evolucionDiagnosticos = Evolucion::where('IdAtencion', $idAtencion)
            ->with(['evolucionDiagnosticos.diagnostico']) // asegúrate de tener esta relación también
            ->get()
            ->flatMap(function ($evolucion) {
                return $evolucion->evolucionDiagnosticos->map(function ($diag) {
                    return [
                        'value' => $diag->IdDiagnostico,
                        'text' => ($diag->diagnostico->CodigoCIE10 ?? '') . ' - ' . ($diag->diagnostico->Descripcion ?? 'Sin descripción'),
                        'source' => 'Evolución',
                    ];
                });
            });
    
        // 3. Unir ambos y quitar duplicados por `value`
        return $atencion->merge($evolucionDiagnosticos)->unique('value')->values();
    }
    public function getMetaTipoSolicitudForm(Request $request)
    {
        $data['tipoSolicitudes'] = TipoSolicitud::DisplaySelect();
        $data['biopsiapieza'] = TipoBiopsiaPieza::DisplaySelect();
        $data['medicos'] = Medico::DisplaySelect();
        $data['tipoExamenes'] = TipoExamen::DisplaySelect();

        // Obtener el IdAtencion de los parámetros de consulta
        $idAtencion = $request->input('IdAtencion');

        // // Validar que IdAtencion esté presente
        if (!$idAtencion) {
            return response()->json(['error' => 'IdAtencion es requerido'], 400);
        }
        // // Obtener las recetas de la atención específica con IdPuntoCarga = 3
        // $recetas = RecetaServ::where('IdAtencion', $idAtencion)
        //     ->where('IdPuntoCarga', 3)
        //     ->with(['detalles.item']) // Cargar detalles y productos asociados
        //     ->get();

        // // Formatear los detalles de las recetas para obtener los productos
        // $data['solicitudCE'] = $recetas->flatMap(function ($receta) {
        //     return $receta->detalles->map(function ($detalle) {
        //         return [
        //             'IdProducto' => $detalle->item->IdProducto, // Id del producto
        //             'Nombre' => $detalle->item->Nombre, // Nombre del producto
        //         ];
        //     });
        // });
        // Obtener los diagnósticos de la atención usando el scope DisplaySelect
        // $data['diagnosticosList'] = AtencionDiagnostico::DisplaySelect($idAtencion);
        $data['diagnosticosList'] = $this->getDiagnosticosList($idAtencion);
        $data['solicitudCE'] = FactCatalogoServiciosPtos::DisplaySelect();


        return response()->json($data);
    }
    public function getSolicitudForm(Request $request, $idAtencion)
    {
        // Obtener datos de tipo de solicitudes y exámenes
        $data['tipoSolicitudes'] = TipoSolicitud::DisplaySelect();
        $data['tipoExamenes'] = TipoExamen::DisplaySelect();

        // Obtener las recetas de la atención específica con IdPuntoCarga = 3
        $recetas = RecetaServ::where('IdAtencion', $idAtencion)
            ->where('IdPuntoCarga', 3)
            ->get();

        // Formatear las recetas para el autocomplete
        $data['solicitudCE'] = $recetas->map(function ($receta) {
            return [
                'value' => $receta->IdReceta, // Valor que se enviará al seleccionar
                'label' => $receta->Descripcion, // Texto que se mostrará en el autocomplete
            ];
        });

        return response()->json($data);
    }
    public function getMetaOrganismosForm(Request $request)
    {   
        $data['metodosEva'] = MetodoEvaluacion::DisplaySelect();
        $data['origenmuestra'] = OrigenMuestra::DisplaySelect();
        $data['organismosMeta'] = Organismos::DisplaySelect();
        $data['cambiosMeta'] = CambiosCelulares::DisplaySelect();
        $data['anormalidadesMeta'] = Anormalidades::DisplaySelect();

        return response()->json($data);
    }

}
