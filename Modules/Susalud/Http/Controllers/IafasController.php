<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Susalud\Http\Requests\IafasRequest;
use Modules\Susalud\Http\Resources\IafasResource;
use Modules\Susalud\Models\Catalogo\Iafas;

class IafasController extends Controller
{
    public function index(Request $request)
    {   
        $data = Iafas::query()
            ->when($request->searchBy === 'nombre' && $request->searchText, function ($query) use ($request) {
                return $query->where('NO_SHORTNAME', 'like', '%' . $request->searchText . '%')
                    ->orWhere('NO_IAFASNAME', 'like', '%' . $request->searchText . '%');
            })
            ->when($request->searchBy === 'codigo' && $request->searchText, function ($query) use ($request) {
                return $query->where('CO_IAFASCODE', 'like', $request->searchText);
            })
            ->when($request->searchBy === 'ruc' && $request->searchText, function ($query) use ($request) {
                return $query->where('DE_IAFASRUCS', 'like', $request->searchText);
            })
            ->when($request->soloConvenios, function ($query) {
                return $query->where('HAY_CONVENIO', true);
            })
            ->orderBy('Id')
            ->paginate($request->itemsPerPage ?? 10);
        return IafasResource::collection($data);
    }

    public function show(Iafas $iafas)
    {   
        return new IafasResource($iafas);
    }

    public function store(IafasRequest $request)
    {   
        DB::beginTransaction();
        try {
            $iafas = (new Iafas())->saveData($request);
            // return new IafasResource($iafas);
            DB::commit();
            return new IafasResource($iafas);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function update(IafasRequest $request, Iafas $iafas)
    {   
        DB::beginTransaction();
        try {
            $iafas->saveData($request);
            // return new IafasResource($iafas);
            DB::commit();
            return new IafasResource($iafas);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }
    
    public function destroy(Iafas $iafas)
    {   
        DB::beginTransaction();
        try {
            $deleted = $iafas->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }
}
