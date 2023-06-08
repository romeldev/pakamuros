<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Models\Archivero;
use Modules\ArchivoClinico\Http\Resources\ArchiveroListRes;
use Modules\ArchivoClinico\Http\Resources\ArchiveroRes;

class ArchiveroController extends Controller
{
    public function index(Request $request)
    {
        $records = Archivero::with(['empleado','digitos_asignados'])->paginate();
        return ArchiveroListRes::collection($records);
    }

    public function show(Archivero $archivero)
    {
        $record = new ArchiveroRes($archivero);
        return response()->json($record, 200);
    }

    public function store(Request $request)
    {

        $record = Archivero::create($request->all());
        $digitos_id = $request->digitos_id;
        $record->digitos_asignados()->sync($digitos_id);
        $srv_id = $request->servicios_id;
        $record->servicios()->sync($srv_id);
        return response()->json($record, 201);
    }
}
