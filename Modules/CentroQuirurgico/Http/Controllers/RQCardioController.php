<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RQCardioController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('centroquirurgico::index');
    }

    public function store(Request $request)
    {
        //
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
}
