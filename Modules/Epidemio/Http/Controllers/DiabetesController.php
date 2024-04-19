<?php

namespace Modules\Epidemio\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DiabetesController extends Controller
{
    public function index()
    {
        return [];
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('epidemio::show');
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
