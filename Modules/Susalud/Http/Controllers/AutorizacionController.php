<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Susalud\Services\AutorizacionService;

class AutorizacionController extends Controller
{
    protected AutorizacionService $autorizacionService;

    public function __construct(AutorizacionService $autorizacionService)
    {
        $this->autorizacionService = $autorizacionService;
    }

    public function buildReqCodFromAseg(Request $request)
    {
        $data = $this->autorizacionService->buildReqCodFromAseg(
            $request->input('idReceptor'),
            $request->input('asegurado')
        );
        return response()->json($data);
    }

    public function buildReqSolFromAseg(Request $request)
    {
        $data = $this->autorizacionService->buildReqSolFromAseg(
            $request->input('idReceptor'),
            $request->input('asegurado')
        );
        return response()->json($data);
    }
}
