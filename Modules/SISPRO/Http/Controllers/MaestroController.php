<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class MaestroController extends Controller
{
    public function index(Request $request)
    {

        $data = $this->getConfigTable('sispro', 'm_preventivos');


        return 'hola';
    }


    public function getConfigTable($conn, $table)
    {
        // obtener los campos y el tipo de campo de la tabla sql server
        $sql = "SELECT COLUMN_NAME, DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '$table'";
        $data = \DB::connection($conn)->select($sql);
        $cols = [];
    }
}
