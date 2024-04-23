<?php

namespace Modules\Firma\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Models\Documento;

class DocController extends Controller
{
    public function report($id)
    {
        $doc = Documento::findByUuid($id);
        return $doc->content('inline');
    }
}
