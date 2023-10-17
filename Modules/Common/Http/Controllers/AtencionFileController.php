<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Requests\AtencionFileRequest;
use Modules\Common\Http\Resources\AtencionFileResource;
use Modules\Common\Models\AtencionFile;

class AtencionFileController extends Controller
{
    public function index(Request $request)
    {
        $query = AtencionFile::query();
        isset($request->IdCuenta) && $query->where('IdCuenta', $request->IdCuenta);
        isset($request->IdPuntoCarga) && $query->where('IdPuntoCarga', $request->IdPuntoCarga);
        $records = $query->get();
        return response()->json(AtencionFileResource::collection($records));
    }

    public function store(AtencionFileRequest $request)
    {
        $record = AtencionFile::createAndSend($request->all());
        auditSIGH($record, 'A');

        return response()->json(new AtencionFileResource($record));
    }

    public function show(AtencionFile $atencionFile, Request $request)
    {
        $user = auth()->user();
        $fullname = $user->FullName;
        $path = $atencionFile->getFile($fullname);
        $content = file_get_contents($path);
        unlink($path);
        auditSIGH($atencionFile, 'C');
        return new Response($content, 200, array(
            'Content-Type' => "application/$atencionFile->Extension",
            'Content-Disposition' => 'inline; filename="'.$atencionFile->Nombre.'"',
        ));
    }

    public function destroy(AtencionFile $atencionFile)
    {
        $atencionFile->delete();
        return response()->json("Ok");
    }
}
