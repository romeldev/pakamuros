<?php

namespace Modules\Facturacion\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Facturacion\Http\Requests\ValorizacionBuscarProductoRequest;
use Modules\Facturacion\Http\Requests\ValorizacionCalculateRecurso;
use Modules\Facturacion\Http\Requests\ValorizacionRequest;
use Modules\Facturacion\Http\Resources\ValorizacionBuscarProductoResource;
use Modules\Facturacion\Http\Resources\ValorizacionResource;
use Modules\Facturacion\Http\Resources\ValorizacionShowResource;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\Valorizacion;
use Modules\Facturacion\Services\ValorizacionAtencionService;
use Modules\Facturacion\Services\ValorizacionFuaService;
use Modules\SISPRO\Models\Fua;

class ValorizacionController extends Controller
{
    public function index(Request $request)
    {
        $data = Valorizacion::query()
            ->when($request->Nombre, function($query, $value) {
                $query->where('Nombre', 'like', '%'.$value.'%');
            })
            ->when($request->Fecha, function($query, $value) {
                $query->where(DB::raw('CONVERT(DATE, FechaRegistro)'), '<=', $value);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;
        return ValorizacionResource::collection($data);
    }

    public function store(ValorizacionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $valorizacion = (new Valorizacion())->saveData($request);
            // return new ValorizacionResource($valorizacion);
            DB::connection('sigh')->commit();
            return new ValorizacionResource($valorizacion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Valorizacion $valorizacion)
    {
        return new ValorizacionShowResource($valorizacion);
    }

    public function update(ValorizacionRequest $request, Valorizacion $valorizacion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $valorizacion->saveData($request);
            // return new ValorizacionResource($valorizacion);
            DB::connection('sigh')->commit();
            return new ValorizacionResource($valorizacion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Valorizacion $valorizacion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $valorizacion->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarProductos(ValorizacionBuscarProductoRequest $request)
    {
        $data = CatalogoServicio::query()
            ->when($request->text, function($query) use ($request) {
                $query->where(function($query) use($request) {
                    $query->where('Nombre', 'like', '%'.$request->text.'%')
                        ->orWhere('Codigo', 'like', '%'.$request->text.'%');
                });
            })
            ->whereHas('Precios', function($query) use($request) {
                $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdFinanciamiento);
            })
            ->with(['Precios' => function($query) use($request) {
                $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdFinanciamiento);
            }])
            ->paginate(10);

        return ValorizacionBuscarProductoResource::collection($data);
    }


    public function calculateRecurso(ValorizacionCalculateRecurso $request)
    {
        if($request->TipoRecurso === Valorizacion::TIPO_RECURSO_FUA) {
            $recurso = Fua::findByLoteCorrelativo($request->CodigoRecurso);
            $valorizacion = ValorizacionFuaService::calculate($recurso->IdFua);
            return new ValorizacionShowResource($valorizacion);
        }
        
        else  if($request->TipoRecurso === Valorizacion::TIPO_RECURSO_ATENCION) {
            $recurso = Atencion::findByIdCuenta($request->CodigoRecurso);
            $valorizacion = ValorizacionAtencionService::calculate($recurso->IdAtencion);
            return new ValorizacionShowResource($valorizacion);
        }
        
        else {
            throw new \Exception('Tipo de recurso no soportado');
        }
    }
}

