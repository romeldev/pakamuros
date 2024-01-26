<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Resources\SyncCatalogoResource;
use Modules\SISPRO\Models\SyncCatalogo;

class SyncCatalogoController extends Controller
{
    public function index(Request $request)
    {
        SyncCatalogo::fetch();

        $data = SyncCatalogo::all();

        return SyncCatalogoResource::collection($data);
    }

    public function sync(SyncCatalogo $syncCatalogo)
    {
        if($syncCatalogo->Nombre === 'servicio'){
            $syncCatalogo->syncServicios();
        }

        if($syncCatalogo->Nombre === 'cpms'){
            $syncCatalogo->syncCpms();
        }

        if($syncCatalogo->Nombre === 'diagnostico'){
            $syncCatalogo->syncDiagnosticos();
        }

        if($syncCatalogo->Nombre === 'insumo'){
            $syncCatalogo->syncInsumos();
        }

        if($syncCatalogo->Nombre === 'medicamento'){
            $syncCatalogo->syncMedicamentos();
        }
        
        return new SyncCatalogoResource($syncCatalogo);
    }
}
