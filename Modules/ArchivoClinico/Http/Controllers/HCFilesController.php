<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Services\FTPSrv;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Models\FTPReader;

class HCFilesController extends Controller
{
    function index(Request $request)
    {
        $ftpSrv = new FTPSrv();
        $hc_dir = "/ARCHIVO CLINICO VIRTUAL";
        $files_arr = $ftpSrv->list($hc_dir);
        $readers = $files_arr->filter(function ($reader) {
            return $reader->is_dir();
        });

        $per_page = $request->input('per_page', 15);
        $page = $request->input('page', 1);
        $paginated = paginate($readers, $per_page, $page);

        return response()->json($paginated);
    }

    public function show($dir)
    {
        return $this->show_dir($dir);
    }

    public function stream(Request $request){
        $file_dir = $request->input('file_dir');
        $temp_dir = sys_get_temp_dir();
        //concat temp_dir with file name
        $filename = basename($file_dir);
        $temp = $temp_dir . '/' . $filename;
        $ftpSrv = new FTPSrv();
        $ftpSrv->get($file_dir, $temp);
        $content = file_get_contents($temp);
        unlink($temp);
        return new Response($content, 200, array(
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ));
    }

    private function show_dir($dir)
    {
        $hc_dir = "/ARCHIVO CLINICO VIRTUAL";
        $hc_dir .= "/" . $dir;
        $ftpSrv = new FTPSrv();
        $files_arr = $ftpSrv->list($hc_dir);
        $readers = $files_arr->filter(function ($reader) {
            return $reader->is_file();
        });

        //extract ident from readers
        $iden = null;
        $data = [];
        $readers = $readers->each(function ($reader) use (&$iden, &$data) {
            if (strpos($reader->getName(), 'IDENTIFICACION') !== false) {
                $iden = $reader;
            } else {
                $data[] = $reader;
            }
        });

        $records = (object)[
            'ident' => $iden,
            'data' => $data
        ];

        return response()->json($records);
    }

    private function show_file($dir)
    {
        $ftpSrv = new FTPSrv();
        $fp = tmpfile();
        $ftpSrv->get($dir, $fp);
        return response()->file($dir);
    }
}
