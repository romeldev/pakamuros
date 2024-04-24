<?php

namespace Modules\Firma\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Models\Documento;

class DocController extends Controller
{
    public function report($id)
    {
        // id es interger
        if( is_numeric($id) ){
            $doc = Documento::find($id);
            return $doc->content('inline');
        }else {
            $doc = Documento::findByUuid($id);
            return $doc->content('inline');
        }
    }
}
