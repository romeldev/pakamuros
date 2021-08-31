<?php

namespace Modules\Inventario\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\CatalogoBienesSIGA;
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
        return CatalogoBienesSIGA::WHERE('TIPO_BIEN','=','B')->get();
    }
}
