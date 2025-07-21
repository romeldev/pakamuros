<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use App\SIGH\Models\Common\FactCatalogoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\FactCatalogoServiciosHosp;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use Modules\Rehabilitacion\Models\Procedimiento;
use Modules\Rehabilitacion\Models\SesionTerapia;
use Modules\Rehabilitacion\Models\Terapia;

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

    private function getMetaOrdenTerapiaForm($request)
    {
        $idTipoFinanciamiento = $request->input('idTipoFinanciamiento');
        
        $terapias = Terapia::all();
        
        // Obtener todos los procedimientos inicialmente
        $procedimientos = Procedimiento::all();
        
        // Si se proporciona financiamiento, filtrar por procedimientos con precio disponible
        if($idTipoFinanciamiento) {
            $procedimientos = $procedimientos->filter(function ($proc) use ($idTipoFinanciamiento) {
                $precio = $this->getPrecioProcedimiento($proc->Codigo, $idTipoFinanciamiento);
                return $precio > 0; // Solo mantener procedimientos con precio definido
            });
        }

        // Para los procedimientos que pasaron el filtro, asignar el precio
        $procedimientos->each(function ($proc) use ($idTipoFinanciamiento) {
            $proc->Precio = $this->getPrecioProcedimiento($proc->Codigo, $idTipoFinanciamiento);
        });

        return [
            'procedimientos' => $procedimientos->values(), // values() para reindexar el array
            'terapias' => $terapias,
        ];
    }

    private function getPrecioProcedimiento($codigo, $idTipoFinanciamiento)
    {
        $catalogo = FactCatalogoServicio::where('Codigo', $codigo)->first();
        
        if(!$catalogo) return 0;
        
        $precio = FactCatalogoServiciosHosp::where('IdProducto', $catalogo->IdProducto)
                    ->where('IdTipoFinanciamiento', $idTipoFinanciamiento)
                    ->value('PrecioUnitario');
        
        return $precio ? (float) $precio : 0; // Convertir a float para seguridad
    }
    private function getMetaTerapiSesionForm($request)
    {
        $data['sesionEstados'] = SesionTerapia::estados();
        $data['ordenEstados'] = OrdenTerapia::estados();
        $data['tiposEvoluciones'] = OrdenTerapia::tiposEvoluciones();
        return $data;
    }
}
