<?php

namespace Modules\Programacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Programacion\Http\Resources\VwProgramacionServiciosResource;
use Modules\Programacion\Models\VwProgramacionServicios;

class VwProgramacionServiciosController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = VwProgramacionServicios::query();
        $query->orderBy('Anio','desc')->orderBy('mes','desc');
/*
        ->when($request->IdPeriodoProgramacion,function($query, $value){          
            $query->where('IdPeriodoProgramacion',$value);
        })
        ->when($request->IdDepartamento,function($query, $value){          
            $query->where('IdDepartamento',$value);
        })
        ->when($request->IdUps,function($query, $value){          
            $query->where('IdUps',$value);
        })
        ->when($request->IdEspecialidad,function($query, $value){          
            $query->where('IdEspecialidad',$value);
        });*/

        $records=$query->paginate($request->itemsPerPage);
        
        return VwProgramacionServiciosResource::collection($records);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('programacion::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('programacion::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('programacion::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
