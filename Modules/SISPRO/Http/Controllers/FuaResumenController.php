<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\FuaResumenRequest;
use Modules\SISPRO\Http\Resources\FuaResumenShowResource;
use Modules\SISPRO\Models\FuaResumen;

class FuaResumenController extends Controller
{
    public function index(Request $request)
    {
        
    }

    public function store(FuaResumenRequest $request)
    {

    }

    public function update(FuaResumenRequest $request, FuaResumen $fuaResumen)
    {

    }

    public function show(FuaResumen $fuaResumen )
    {
        return new FuaResumenShowResource($fuaResumen);
    }

    public function destroy(FuaResumen $fuaResumen)
    {

    }
}
