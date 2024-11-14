<?php

namespace Modules\Libreria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Libreria\Http\Resources\LibFileResource;
use Modules\Libreria\Models\LibFile;
use Illuminate\Http\Response;
use Modules\Libreria\Http\Requests\LibFileRequest;

class LibFileController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request->all());
        $records = $query->paginate($request->input('per_page', 10));
        return LibFileResource::collection($records);
    }

    public function store(LibFileRequest $request)
    {
        ini_set('post_max_size', '-1');
        ini_set('upload_max_filesize', '-1');
        $record = (new LibFile())->saveData($request->all());
        auditSIGH($record, 'A');

        return response()->json(new LibFileResource($record));
    }

    public function update(LibFileRequest $request, LibFile $libFile)
    {
        ini_set('post_max_size', '-1');
        ini_set('upload_max_filesize', '-1');
        $libFile->saveData($request->all());
        auditSIGH($libFile, 'M');
        return response()->json(new LibFileResource($libFile));
    }

    public function show(LibFile $libFile, Request $request)
    {
        ini_set('post_max_size', '-1');
        ini_set('upload_max_filesize', '-1');
        $user = auth()->user();
        $fullname = $user->FullName;
        $path = $libFile->getFile($fullname);
        $content = file_get_contents($path);
        unlink($path);
        auditSIGH($libFile, 'C');
        return new Response($content, 200, array(
            'Content-Type' => "application/$libFile->Extension",
            'Content-Disposition' => 'inline; filename="' . $libFile->Nombre . '"',
        ));
    }

    public function destroy(LibFile $libFile)
    {
        $libFile->delete();
        return response()->json("Ok");
    }

    private function getData($filters)
    {
        $query = LibFile::query()
            ->orderBy('Nombre');
        isset($filters['Nombre']) && $query->where('Nombre', 'like', "%{$filters['Nombre']}%");
        isset($filters['EtiquetasIds']) && count($filters['EtiquetasIds']) && $query->whereHas('etiquetas', function ($query) use ($filters) {
            $query->whereIn('LibEtiquetas.IdEtiqueta', $filters['EtiquetasIds']);
        });
        return $query;
    }
}
