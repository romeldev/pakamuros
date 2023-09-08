<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Services\FTPSrv;
use Illuminate\Routing\Controller;

class HCFilesController extends Controller
{
    function index()
    {

        $ftpSrv = new FTPSrv();
        $files_arr = $ftpSrv->nlist("/ARCHIVO CLINICO VIRTUAL");
        return $files_arr;
    }
}
