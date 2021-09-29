<?php

namespace Modules\Inventario\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Inventario\Models\CatalogoBienServicioSIGA;
//use App\Models\Inventario\CatalogoBienesSIGA;
use Illuminate\Http\Request;

class CatalogoSIGAController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return (CatalogoBienServicioSIGA::WhereIsBien()->take(10)->get())->toJson();
    }
}
