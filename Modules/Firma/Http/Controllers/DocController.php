<?php

namespace Modules\Firma\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Firma\Models\Doc;

class DocController extends Controller
{
    public function show(Doc $doc)
    {
        $fileName = $doc->IdDoc.'.pdf';
        $content = base64_decode($doc->Firmado?? $doc->Original);

        return response($content)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$fileName.'"');
    }

    public function destroy(Doc $doc)
    {
        $data['deleted'] = $doc->delete();
        return response()->json($data);
    }
}
