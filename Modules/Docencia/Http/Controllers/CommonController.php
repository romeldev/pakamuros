<?php

namespace Modules\Docencia\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\DocIdentidad;
use Illuminate\Http\Request;
use Modules\Docencia\Models\Consentimiento;
use Modules\Docencia\Models\TipoConsentimiento;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMetaConsentimientoForm(){
        $meta['tiposDoc']       = DocIdentidad::displaySelect();
        $meta['tiposRepresentante'] = Consentimiento::tipoRepresentante();
        $meta['tiposConsentimiento'] = TipoConsentimiento::where('Activo', true)->displaySelect();
        return response()->json($meta);
    }
}
