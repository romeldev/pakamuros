<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Requests\RQCardioRequest;
use Modules\CentroQuirurgico\Http\Resources\RQCardiologicoListResource;
use Modules\CentroQuirurgico\Models\RQCardiologico;

class RQCardioController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $perPage = $request->per_page ?? 10;

        return RQCardiologicoListResource::collection($query->paginate($perPage));
    }

    public function store(RQCardioRequest $request)
    {
        dd($request->all());
    }

    public function show($id)
    {
        return view('centroquirurgico::show');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    private function getData($request){
        $query = RQCardiologico::query();
        return $query;
    }
}
